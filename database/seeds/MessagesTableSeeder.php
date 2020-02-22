<?php

use Illuminate\Database\Seeder;

class MessagesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->message('navbar:home', 'Главная');
        $this->message('navbar:partners', 'Партнёры');
        $this->message('navbar:reviews', 'Отзывы');
        $this->message('navbar:faq', 'FAQ');
        $this->message('navbar:blog', 'Блог');

        $this->message('quote:text', 'Если на деловое предложение банкир отвечает «да», это значит «может быть»; если он отвечает «может быть», это значит «да»; а если он не задумываясь отвечает «нет», значит, это плохой банкир.');
        $this->message('quote:author', 'Андре Костолани');

        $this->message('call-to-action:title', 'Нужны деньги?');
        $this->message('call-to-action:text', 'Наш сайт поможет выбрыть вам выбрать подходящую организацию для оформления займа.');
        $this->message('call-to-action:button', 'Сравнить');

        $this->message('partners:see-all', 'Посмотреть всех');
        $this->message('partners:go', 'Перейти');
        $this->message('partners:amount', 'Сумма');
        $this->message('partners:amount-from', 'от');
        $this->message('partners:amount-to', 'до');
        $this->message('partners:amount-suffix', '₽');
        $this->message('partners:age', 'Возраст');
        $this->message('partners:age-from', 'от');
        $this->message('partners:age-to', 'до');
        $this->message('partners:term', 'Срок');
        $this->message('partners:term-from', 'от');
        $this->message('partners:term-to', 'до');
        $this->message('partners:term-suffix', 'мес.');

        $this->message('reviews:title', 'Что говорят пользователи о нас?');
        $this->message('reviews:description', 'Сотни тысяч человек используют банковские услуги каждый день. Наш сайт помогает найти лучшее предложение среди великого множества. Несколько отзывов от наших постоянных пользователей.');

        $this->message('blog:title', 'Блог');
        $this->message('blog:view-all', 'Показать все');
        $this->message('blog:similar-title', 'Читайте также');

        $this->message('faq:title', 'Ваши вопросы');
        $this->message('faq:description', 'Здесь мы собрали самые частые вопросы о нашем сервисе');
        $this->message('faq:view-all', 'Смотреть все');

        $this->message('footer:brand', preg_replace('/^https?:\/\//', '', url('/')));
        $this->message('footer:copyrights', 'Все права защищены!');
        $this->message('footer:description', 'Наша организация поможет вым подобрать лучшее предложение на рынке в сфере кредитования!');
        $this->message('footer:about-title', 'О нас');
        $this->message('footer:blog', 'Блог');
        $this->message('footer:about', 'О нас');
        $this->message('footer:info-title', 'Информация');
        $this->message('footer:partners', 'Банки');
        $this->message('footer:faq', 'FAQ');

        $this->message('404-page:title', 'Страница не найдена');
        $this->message('404-page:return-home', 'Вернуться домой?');
    }

    protected function message($key, $message)
    {
        $model = new \App\Message;
        $model->key = $key;
        $model->message = $message;
        $model->is_system = true;
        $model->save();
    }
}
