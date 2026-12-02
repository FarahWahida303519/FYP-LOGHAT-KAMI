<?php
declare(strict_types=1);

final class ContributorWorkspace {
    public static function install(): void {
        $ref=database()->getAttribute(PDO::ATTR_DRIVER_NAME)==='mysql' ? 'INT UNSIGNED' : 'INTEGER';
        query("CREATE TABLE IF NOT EXISTS SAVED_WORD (user_id $ref NOT NULL, entry_id $ref NOT NULL, saved_at DATETIME NOT NULL, is_favorite INTEGER NOT NULL DEFAULT 0, PRIMARY KEY (user_id,entry_id), FOREIGN KEY (user_id) REFERENCES USER_ACCOUNT(user_id), FOREIGN KEY (entry_id) REFERENCES DIALECT_ENTRY(entry_id))");
    }

    public static function save(int $id): array {
        $user=member();
        if (!query("SELECT entry_id FROM DIALECT_ENTRY WHERE entry_id=? AND verification_status='approved' AND corpus_id IS NOT NULL",[$id])->fetchColumn()) reject('Only approved corpus words can be saved.',404);
        // The primary key makes repeated clicks and concurrent requests idempotent.
        try {query('INSERT INTO SAVED_WORD (user_id,entry_id,saved_at) SELECT ?,?,CURRENT_TIMESTAMP WHERE NOT EXISTS (SELECT 1 FROM SAVED_WORD WHERE user_id=? AND entry_id=?)',[$user,$id,$user,$id]);}
        catch(PDOException $e) {if(!query('SELECT 1 FROM SAVED_WORD WHERE user_id=? AND entry_id=?',[$user,$id])->fetchColumn())throw $e;}
        return ['saved'=>true,'entry_id'=>$id];
    }

    public static function remove(int $id): array {
        query('DELETE FROM SAVED_WORD WHERE user_id=? AND entry_id=?',[member(),$id]);
        return ['saved'=>false,'entry_id'=>$id];
    }

    public static function favorite(int $id,bool $favorite): array {
        $user=member();
        if(!query('SELECT 1 FROM SAVED_WORD WHERE user_id=? AND entry_id=?',[$user,$id])->fetchColumn())reject('Save this word before adding it to favorites.',404);
        query('UPDATE SAVED_WORD SET is_favorite=? WHERE user_id=? AND entry_id=?',[$favorite?1:0,$user,$id]);
        return ['favorite'=>$favorite,'entry_id'=>$id];
    }

    public static function saved(): array {
        $rows=query('SELECT s.entry_id,s.saved_at,s.is_favorite,e.word,e.contextual_meaning,e.example_sentence,e.word_category,e.verification_status,e.corpus_id,d.district_name AS district,a.area_name AS area FROM SAVED_WORD s JOIN DIALECT_ENTRY e ON e.entry_id=s.entry_id JOIN DISTRICT d ON d.district_id=e.district_id JOIN DIALECT_AREA a ON a.area_id=d.area_id WHERE s.user_id=? ORDER BY s.saved_at DESC,s.entry_id DESC',[member()])->fetchAll();
        foreach($rows as &$row) {
            $row['entry_id']=(int)$row['entry_id'];
            $row['is_favorite']=(bool)$row['is_favorite'];
            $row['available']=$row['verification_status']==='approved' && $row['corpus_id']!==null;
            // Do not expose withdrawn text or private screening/review information to bookmarks.
            if(!$row['available']) foreach(['word','contextual_meaning','example_sentence','word_category','district','area'] as $field)$row[$field]=null;
            unset($row['verification_status'],$row['corpus_id']);
        }
        return $rows;
    }

    public static function result(int $id): array {
        if(!query('SELECT 1 FROM DIALECT_ENTRY WHERE entry_id=? AND user_id=?',[$id,member()])->fetchColumn())reject('This submission is unavailable.',404);
        return DialectEntry::show($id);
    }
}
