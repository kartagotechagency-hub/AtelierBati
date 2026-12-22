<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class ContentRepository
{
    public function faqs(string $locale = 'fr', ?string $page = null, ?int $limit = null): array
    {
        $sql = "SELECT f.*, ft.question, ft.answer FROM faqs f
                LEFT JOIN faq_translations ft ON ft.faq_id=f.id AND ft.locale=:locale
                WHERE f.is_published=true";
        $params = ['locale' => $locale];
        if ($page) { $sql .= " AND f.page = :page"; $params['page'] = $page; }
        $sql .= " ORDER BY f.sort_order ASC, f.id ASC";
        if ($limit) $sql .= " LIMIT " . (int)$limit;
        return Database::fetchAll($sql, $params);
    }

    public function allFaqsAdmin(): array
    {
        return Database::fetchAll("SELECT f.*, ft.question as question_fr, ft.answer as answer_fr FROM faqs f LEFT JOIN faq_translations ft ON ft.faq_id=f.id AND ft.locale='fr' ORDER BY f.sort_order ASC, f.id DESC");
    }

    public function faqTranslations(int $id): array
    {
        $rows = Database::fetchAll('SELECT * FROM faq_translations WHERE faq_id=:id',['id'=>$id]);
        $out=[]; foreach($rows as $r) $out[$r['locale']]=$r; return $out;
    }

    public function saveFaq(array $data, ?int $id=null): int
    {
        return Database::transaction(function() use ($data,$id){
            if ($id) {
                Database::query('UPDATE faqs SET sort_order=:s, is_published=:p, page=:page WHERE id=:id',['s'=>(int)($data['sort_order']??0),'p'=>!empty($data['is_published'])?'true':'false','page'=>$data['page']??'faq','id'=>$id]);
                $fid=$id;
            } else {
                $fid=(int)Database::insert('INSERT INTO faqs (sort_order,is_published,page,created_at) VALUES (:s,:p,:page,NOW()) RETURNING id',['s'=>(int)($data['sort_order']??0),'p'=>!empty($data['is_published'])?'true':'false','page'=>$data['page']??'faq']);
            }
            foreach(['fr','ar','en'] as $loc){
                $t=$data['translations'][$loc]??[];
                Database::query('INSERT INTO faq_translations (faq_id,locale,question,answer) VALUES (:id,:loc,:q,:a)
                    ON CONFLICT (faq_id,locale) DO UPDATE SET question=EXCLUDED.question, answer=EXCLUDED.answer',['id'=>$fid,'loc'=>$loc,'q'=>$t['question']??'','a'=>$t['answer']??'']);
            }
            return $fid;
        });
    }

    public function deleteFaq(int $id): void { Database::query('DELETE FROM faqs WHERE id=:id',['id'=>$id]); }

    public function testimonials(string $locale='fr'): array {
        return Database::fetchAll("SELECT t.*, tt.body FROM testimonials t LEFT JOIN testimonial_translations tt ON tt.testimonial_id=t.id AND tt.locale=:l WHERE t.is_published=true ORDER BY t.sort_order ASC, t.id DESC",['l'=>$locale]);
    }
    public function allTestimonialsAdmin(): array {
        return Database::fetchAll("SELECT t.*, tt.body as body_fr FROM testimonials t LEFT JOIN testimonial_translations tt ON tt.testimonial_id=t.id AND tt.locale='fr' ORDER BY t.sort_order ASC, t.id DESC");
    }
    public function testimonialTranslations(int $id): array { $rows=Database::fetchAll('SELECT * FROM testimonial_translations WHERE testimonial_id=:id',['id'=>$id]); $out=[]; foreach($rows as $r)$out[$r['locale']]=$r; return $out; }
    public function saveTestimonial(array $data, ?int $id=null): int {
        return Database::transaction(function() use ($data,$id){
            $params=['author_name'=>$data['author_name']?:null,'author_role'=>$data['author_role']?:null,'is_published'=>!empty($data['is_published'])?'true':'false','is_sample'=>!empty($data['is_sample'])?'true':'false','sort_order'=>(int)($data['sort_order']??0)];
            if($id){ $params['id']=$id; Database::query('UPDATE testimonials SET author_name=:author_name,author_role=:author_role,is_published=:is_published,is_sample=:is_sample,sort_order=:sort_order WHERE id=:id',$params); $tid=$id; }
            else { $tid=(int)Database::insert('INSERT INTO testimonials (author_name,author_role,is_published,is_sample,sort_order,created_at) VALUES (:author_name,:author_role,:is_published,:is_sample,:sort_order,NOW()) RETURNING id',$params); }
            foreach(['fr','ar','en'] as $loc){ $t=$data['translations'][$loc]??[]; Database::query('INSERT INTO testimonial_translations (testimonial_id,locale,body) VALUES (:id,:loc,:body) ON CONFLICT (testimonial_id,locale) DO UPDATE SET body=EXCLUDED.body',['id'=>$tid,'loc'=>$loc,'body'=>$t['body']??'']); }
            return $tid;
        });
    }
    public function deleteTestimonial(int $id): void { Database::query('DELETE FROM testimonials WHERE id=:id',['id'=>$id]); }
}
