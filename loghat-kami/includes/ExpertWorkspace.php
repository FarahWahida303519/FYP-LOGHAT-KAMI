<?php
declare(strict_types=1);

final class ExpertWorkspace {
    public static function install(): void {
        $mysql = database()->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        $id = $mysql ? 'INTEGER PRIMARY KEY AUTO_INCREMENT' : 'INTEGER PRIMARY KEY';
        query("CREATE TABLE IF NOT EXISTS EXPERT_CATEGORY (category_id $id, name VARCHAR(100) NOT NULL UNIQUE, description VARCHAR(500) NOT NULL, icon VARCHAR(30) NOT NULL, active INTEGER NOT NULL DEFAULT 1)");
        $ref = $mysql ? 'INT UNSIGNED' : 'INTEGER';
        query("CREATE TABLE IF NOT EXISTS EXPERT_DRAFT (expert_id $ref NOT NULL, entry_id $ref NOT NULL, payload TEXT NOT NULL, updated_at DATETIME NOT NULL, PRIMARY KEY (expert_id,entry_id), FOREIGN KEY (expert_id) REFERENCES LANGUAGE_EXPERT(expert_id), FOREIGN KEY (entry_id) REFERENCES DIALECT_ENTRY(entry_id))");
        if (!(int)query('SELECT COUNT(*) FROM EXPERT_CATEGORY')->fetchColumn()) {
            foreach ([['Noun','People, places, objects and concepts','box'],['Verb','Actions and activities','activity'],['Adjective','Descriptions and characteristics','tag'],['Adverb','Manner, time and frequency','clock'],['Pronoun','Words that replace a noun','users'],['Expression','Idioms and everyday expressions','message'],['Interjection','Emotion and exclamation','alert'],['Others','Other word forms','layers']] as $row)
                query('INSERT INTO EXPERT_CATEGORY (name,description,icon) VALUES (?,?,?)',$row);
        }
    }

    public static function entries(): array {
        expertId();
        return query('SELECT e.*, d.district_name AS district, a.area_name AS area, u.full_name AS contributor, u.speaker_id FROM DIALECT_ENTRY e JOIN DISTRICT d ON d.district_id=e.district_id JOIN DIALECT_AREA a ON a.area_id=d.area_id JOIN USER_ACCOUNT u ON u.user_id=e.user_id ORDER BY e.submitted_at DESC,e.entry_id DESC')->fetchAll();
    }

    public static function categories(): array {
        return query('SELECT c.*, (SELECT COUNT(*) FROM DIALECT_ENTRY e WHERE e.word_category=c.name) AS total FROM EXPERT_CATEGORY c ORDER BY c.category_id')->fetchAll();
    }

    public static function category(array $data): void {
        expertId();
        $id = (int)($data['category_id'] ?? 0);
        $action = $data['action'] ?? '';
        $old = $id ? query('SELECT * FROM EXPERT_CATEGORY WHERE category_id=?',[$id])->fetch() : null;
        if ($id && !$old) reject('This category no longer exists.',404);
        if ($action === 'delete_category') {
            if (query('SELECT COUNT(*) FROM DIALECT_ENTRY WHERE word_category=?',[$old['name']])->fetchColumn()) reject('This category is used by submissions. Set it to inactive instead.');
            query('DELETE FROM EXPERT_CATEGORY WHERE category_id=?',[$id]);
            return;
        }
        $name = textField($data,'name',100);
        $description = textField($data,'description',500);
        $icon = textField($data,'icon',30);
        if (!in_array($icon,['box','activity','tag','clock','users','message','alert','layers'],true)) reject('Select a category icon.');
        $active = ($data['active'] ?? '') === '1' ? 1 : 0;
        if (query('SELECT category_id FROM EXPERT_CATEGORY WHERE LOWER(name)=LOWER(?) AND category_id<>?',[$name,$id])->fetchColumn()) reject('A category with this name already exists.');
        $db=database(); $db->beginTransaction();
        try {
            if ($id) {
                query('UPDATE EXPERT_CATEGORY SET name=?,description=?,icon=?,active=? WHERE category_id=?',[$name,$description,$icon,$active,$id]);
                query('UPDATE DIALECT_ENTRY SET word_category=? WHERE word_category=?',[$name,$old['name']]);
            } else query('INSERT INTO EXPERT_CATEGORY (name,description,icon,active) VALUES (?,?,?,?)',[$name,$description,$icon,$active]);
            $db->commit();
        } catch(Throwable $e) { $db->rollBack(); throw $e; }
    }

    public static function draft(int $id): ?array {
        $row=query('SELECT payload,updated_at FROM EXPERT_DRAFT WHERE expert_id=? AND entry_id=?',[expertId(),$id])->fetch();
        if (!$row) return null;
        return ['data'=>json_decode($row['payload'],true,32,JSON_THROW_ON_ERROR),'updated_at'=>$row['updated_at']];
    }

    public static function saveDraft(int $id,array $data): void {
        $expert=expertId();
        DialectEntry::show($id);
        $fields=DialectEntry::wording($data);
        $fields['reason']=textField($data,'reason',1500,false);
        $fields['decision']=in_array($data['decision'] ?? '',['approved','rejected','clarification'],true) ? $data['decision'] : 'approved';
        $fields['expected_review_id']=(int)($data['expected_review_id'] ?? 0);
        $db=database();$db->beginTransaction();
        try {
            query('DELETE FROM EXPERT_DRAFT WHERE expert_id=? AND entry_id=?',[$expert,$id]);
            query('INSERT INTO EXPERT_DRAFT (expert_id,entry_id,payload,updated_at) VALUES (?,?,?,CURRENT_TIMESTAMP)',[$expert,$id,json_encode($fields,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE)]);
            $db->commit();
        } catch(Throwable $e) {$db->rollBack();throw $e;}
    }
}
