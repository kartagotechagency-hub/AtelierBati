<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller; use App\Core\I18n; use App\Core\Csrf; use App\Core\Auth;
use App\Repositories\ContentRepository;

class ContentAdminController extends Controller {
    public function index(array $params): void { $this->redirect(base_url('/admin/content/faqs')); }
    public function faqs(array $params): void {
        I18n::init('fr'); $repo = new ContentRepository();
        $items = $repo->allFaqsAdmin();
        $this->adminView('admin/content/faqs', ['adminTitle'=>'FAQ','activeAdmin'=>'content','items'=>$items]);
    }
    public function storeFaq(array $params): void { $this->saveFaq(null); }
    public function updateFaq(array $params): void { $this->saveFaq((int)($params['id']??0)); }
    private function saveFaq(?int $id): void {
        I18n::init('fr'); Csrf::verifyOrFail();
        $data = [
            'sort_order'=>(int)($_POST['sort_order']??0),
            'is_published'=>!empty($_POST['is_published']),
            'page'=>trim((string)($_POST['page']??'faq')),
            'translations'=>$_POST['translations']??[],
        ];
        $newId = (new ContentRepository())->saveFaq($data, $id);
        Auth::log($id?'faq.update':'faq.create','faqs',$newId,'FAQ saved');
        flash('success', t('admin.common.saved'));
        $this->redirect(base_url('/admin/content/faqs'));
    }
    public function deleteFaq(array $params): void {
        I18n::init('fr'); Csrf::verifyOrFail();
        $id=(int)($params['id']??0); (new ContentRepository())->deleteFaq($id);
        Auth::log('faq.delete','faqs',$id,'FAQ deleted');
        flash('success', t('admin.common.deleted'));
        $this->redirect(base_url('/admin/content/faqs'));
    }

    public function testimonials(array $params): void {
        I18n::init('fr'); $repo = new ContentRepository();
        $items = $repo->allTestimonialsAdmin();
        $this->adminView('admin/content/testimonials', ['adminTitle'=>'Témoignages','activeAdmin'=>'content','items'=>$items]);
    }
    public function storeTestimonial(array $params): void { $this->saveTestimonial(null); }
    public function updateTestimonial(array $params): void { $this->saveTestimonial((int)($params['id']??0)); }
    private function saveTestimonial(?int $id): void {
        I18n::init('fr'); Csrf::verifyOrFail();
        $data = [
            'author_name'=>trim((string)($_POST['author_name']??'')),
            'author_role'=>trim((string)($_POST['author_role']??'')),
            'is_published'=>!empty($_POST['is_published']),
            'is_sample'=>!empty($_POST['is_sample']),
            'sort_order'=>(int)($_POST['sort_order']??0),
            'translations'=>$_POST['translations']??[],
        ];
        $newId=(new ContentRepository())->saveTestimonial($data,$id);
        Auth::log($id?'testimonial.update':'testimonial.create','testimonials',$newId,'Testimonial saved');
        flash('success', t('admin.common.saved'));
        $this->redirect(base_url('/admin/content/testimonials'));
    }
    public function deleteTestimonial(array $params): void {
        I18n::init('fr'); Csrf::verifyOrFail();
        $id=(int)($params['id']??0); (new ContentRepository())->deleteTestimonial($id);
        Auth::log('testimonial.delete','testimonials',$id,'Testimonial deleted');
        flash('success', t('admin.common.deleted'));
        $this->redirect(base_url('/admin/content/testimonials'));
    }
}
