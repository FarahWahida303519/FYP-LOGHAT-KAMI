<?php
declare(strict_types=1);

final class DialectEntry {
    private const FIELDS = 'e.entry_id,e.district_id,e.word,e.contextual_meaning,e.example_sentence,e.word_category,
        e.verification_status,e.submitted_at,d.district_name AS district,d.area_id,a.area_name AS area';
    private const SOURCE = ' FROM DIALECT_ENTRY e JOIN DISTRICT d ON d.district_id=e.district_id
        JOIN DIALECT_AREA a ON a.area_id=d.area_id ';

    public static function geography(): array {
        $areas = query('SELECT * FROM DIALECT_AREA ORDER BY area_id')->fetchAll();
        foreach ($areas as &$area) {
            $area['districts'] = query('SELECT district_id,district_name FROM DISTRICT WHERE area_id=? ORDER BY district_name',[$area['area_id']])->fetchAll();
        }
        return $areas;
    }

    private static function present(array $row, bool $private): array {
        $id = $row['entry_id'];
        $saved=!empty($_SESSION['user_id']) ? query('SELECT is_favorite FROM SAVED_WORD WHERE user_id=? AND entry_id=?',[$_SESSION['user_id'],$id])->fetch() : false;
        $row['is_saved']=(bool)$saved;
        $row['is_favorite']=$saved && (bool)$saved['is_favorite'];
        unset($row['user_id'], $row['corpus_id']);
        $row['recordings'] = query('SELECT audio_id,audio_type FROM AUDIO_RECORDING WHERE entry_id=?',[$id])->fetchAll();
        foreach ($row['recordings'] as &$audio) $audio['url'] = 'api.php?route=/audio/'.$audio['audio_id'];
        if ($private) {
            $row['screening'] = query('SELECT * FROM AI_SCREENING_RESULT WHERE entry_id=?',[$id])->fetch() ?: null;
            $row['reviews'] = query('SELECT verification_id,reviewed_at,decision,correction_notes FROM VERIFICATION_RECORD WHERE entry_id=? ORDER BY verification_id',[$id])->fetchAll();
        }
        return $row;
    }

    public static function show(int $id): array {
        $row = query('SELECT '.self::FIELDS.',e.user_id,e.corpus_id'.self::SOURCE.'WHERE e.entry_id=?',[$id])->fetch();
        if (!$row) reject('Entry unavailable.',404);
        $private = (int)$row['user_id'] === ($_SESSION['user_id'] ?? null);
        if (!$private && !empty($_SESSION['expert_id'])) { expertId(); $private=true; }
        if (!$private && ($row['verification_status'] !== 'approved' || $row['corpus_id'] === null)) reject('Entry unavailable.',404);
        return self::present($row,$private);
    }

    public static function submissions(bool $expert = false): array {
        if ($expert) expertId();
        $rows = query('SELECT '.self::FIELDS.self::SOURCE.($expert?'':'WHERE e.user_id=?').' ORDER BY e.submitted_at DESC,e.entry_id DESC',$expert?[]:[member()])->fetchAll();
        return array_map(fn($row)=>self::present($row,true),$rows);
    }

    public static function corpus(array $input): array {
        $where = "WHERE e.verification_status='approved' AND e.corpus_id IS NOT NULL";
        $params = [];
        $search = textField($input,'q',255,false);
        if ($search !== '') {
            $where .= ' AND (e.word LIKE ? OR e.contextual_meaning LIKE ? OR e.example_sentence LIKE ?)';
            $params = array_fill(0,3,'%'.$search.'%');
        }
        if (!empty($input['district_id'])) { $where .= ' AND e.district_id=?'; $params[]=(int)$input['district_id']; }
        $total = (int)query('SELECT COUNT(*)'.self::SOURCE.$where,$params)->fetchColumn();
        $last = max(1,(int)ceil($total/8));
        $page = max(1,min($last,(int)($input['page'] ?? 1)));
        $sort = ($input['sort'] ?? '') === 'new' ? 'e.submitted_at DESC' : 'e.word';
        $rows = query('SELECT '.self::FIELDS.self::SOURCE.$where." ORDER BY $sort,e.entry_id LIMIT 8 OFFSET ".(($page-1)*8),$params)->fetchAll();
        return ['total'=>$total,'current_page'=>$page,'last_page'=>$last,'data'=>array_map(fn($row)=>self::present($row,false),$rows)];
    }

    public static function wording(array $data): array {
        return ['word'=>textField($data,'word',80),'contextual_meaning'=>textField($data,'contextual_meaning',1000),
            'example_sentence'=>textField($data,'example_sentence',1000),'word_category'=>textField($data,'word_category',255,false) ?: null];
    }

    public static function submitDialectEntry(array $data): array {
        $user = member();
        $district = query('SELECT district_id FROM DISTRICT WHERE district_id=? AND area_id=?',
            [textField($data,'district_id',12),textField($data,'area_id',12)])->fetchColumn();
        if (!$district) reject('Please choose a district in the selected area.');
        $fields = self::wording($data);
        $files = [];
        $db = database();
        $db->beginTransaction();
        try {
            query("INSERT INTO DIALECT_ENTRY (user_id,district_id,word,contextual_meaning,example_sentence,word_category,verification_status,submitted_at)
                VALUES (?,?,?,?,?,?,'pending',CURRENT_TIMESTAMP)",array_merge([$user,$district],array_values($fields)));
            $id = (int)$db->lastInsertId();
            foreach (['word_audio'=>'WORD','sentence_audio'=>'EXAMPLE_SENTENCE'] as $field=>$type) {
                $file = $_FILES[$field] ?? null;
                if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) continue;
                $files[] = AudioRecording::save($id,$type,$file);
            }
            AIScreeningService::screen($id,$fields);
            $db->commit();
            return ['entry_id'=>$id];
        } catch (Throwable $e) {
            $db->rollBack();
            foreach ($files as $file) unlink($file);
            throw $e;
        }
    }
}

final class AIScreeningService {
    public static function screen(int $id, array $fields): void {
        $flags = ['Rule-based preliminary checks only. No AI model is connected.'];
        if (query('SELECT 1 FROM DIALECT_ENTRY WHERE word=? AND entry_id<>? LIMIT 1',[$fields['word'],$id])->fetchColumn())
            $flags[] = 'A potentially related entry exists. An expert should assess genuine variation.';
        if (mb_stripos($fields['example_sentence'],$fields['word']) === false)
            $flags[] = 'Check the relationship between the word and example sentence.';
        query('INSERT INTO AI_SCREENING_RESULT (entry_id,screened_at,spelling_flags,completeness_flags,language_use_flags)
            VALUES (?,CURRENT_TIMESTAMP,?,?,?)',[$id,'Not assessed: no linguistic AI model connected.',
            'Required text and district fields supplied. Audio pronunciation is reviewed by experts.',implode("\n",$flags)]);
    }
}

final class AudioRecording {
    private const TYPES = ['audio/mpeg','audio/wav','audio/x-wav','audio/ogg','application/ogg','audio/mp4','audio/x-m4a','audio/webm','video/webm'];
    private static function directory(): string {
        $settings = require __DIR__.'/database.local.php';
        return ($settings['storage'] ?? __DIR__).'/recordings';
    }
    public static function save(int $id,string $type,array $file): string {
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 5*1024*1024 || !is_uploaded_file($file['tmp_name']))
            reject('Please choose an audio file up to 5 MB.');
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!in_array($mime,self::TYPES,true)) reject('Please choose a supported audio format.');
        $dir = self::directory();
        if (!is_dir($dir) && !mkdir($dir,0700,true) && !is_dir($dir)) throw new RuntimeException('Storage unavailable');
        $name = bin2hex(random_bytes(24));
        $path = $dir.'/'.$name;
        if (!move_uploaded_file($file['tmp_name'],$path)) throw new RuntimeException('Storage unavailable');
        try {
            query('INSERT INTO AUDIO_RECORDING (entry_id,audio_type,file_path,uploaded_at) VALUES (?,?,?,CURRENT_TIMESTAMP)',[$id,$type,$name]);
        } catch (Throwable $e) { unlink($path); throw $e; }
        return $path;
    }
    public static function play(int $id): void {
        $audio = query('SELECT entry_id,file_path FROM AUDIO_RECORDING WHERE audio_id=?',[$id])->fetch();
        if (!$audio) reject('Entry unavailable.',404);
        DialectEntry::show((int)$audio['entry_id']);
        $path=self::directory().'/'.basename($audio['file_path']);
        if (!is_file($path)) reject('Entry unavailable.',404);
        header('Content-Type: '.(new finfo(FILEINFO_MIME_TYPE))->file($path));
        header('Content-Length: '.filesize($path));
        session_write_close();
        readfile($path);
    }
}

final class LanguageExpert {
    public static function reviewSubmission(int $entryId,array $data): array {
        $expert = expertId();
        $decision = $data['decision'] ?? null;
        if (!in_array($decision,['approved','rejected','clarification'],true)) reject('Please check the details you entered.');
        $reason = textField($data,'reason',1500);
        $after = DialectEntry::wording($data);
        $db=database();
        $db->beginTransaction();
        try {
            // Lock before checking the previous review, including when using SQLite.
            query('UPDATE DIALECT_ENTRY SET entry_id=entry_id WHERE entry_id=?',[$entryId]);
            $before=query('SELECT word,contextual_meaning,example_sentence,word_category FROM DIALECT_ENTRY WHERE entry_id=?',[$entryId])->fetch();
            if (!$before) reject('Entry unavailable.',404);
            $latest=(int)query('SELECT MAX(verification_id) FROM VERIFICATION_RECORD WHERE entry_id=?',[$entryId])->fetchColumn();
            if ($latest !== ($data['expected_review_id'] ?? null)) reject('Another review was saved. Reload before making a decision.',409);
            query('UPDATE DIALECT_ENTRY SET word=?,contextual_meaning=?,example_sentence=?,word_category=?,verification_status=?,corpus_id=? WHERE entry_id=?',
                array_merge(array_values($after),[$decision,$decision==='approved'?1:null,$entryId]));
            query('INSERT INTO VERIFICATION_RECORD (entry_id,expert_id,reviewed_at,decision,correction_notes) VALUES (?,?,CURRENT_TIMESTAMP,?,?)',
                [$entryId,$expert,$decision,json_encode(['reason'=>$reason,'before'=>$before,'after'=>$after],JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE)]);
            query('UPDATE VERIFIED_CORPUS SET last_updated=CURRENT_TIMESTAMP WHERE corpus_id=1');
            query('DELETE FROM EXPERT_DRAFT WHERE expert_id=? AND entry_id=?',[$expert,$entryId]);
            $db->commit();
            return ['saved'=>true];
        } catch(Throwable $e) { $db->rollBack(); throw $e; }
    }
}
