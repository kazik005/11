<?php

use Illuminate\Database\Seeder;

class PaymentSystemsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->system('bank_account', 'Банковский счет');
        $this->system('visa', 'Банковская карта VISA');
        $this->system('mir', 'Банковская карта МИР');
        $this->system('maestro', 'Банковская карта Maestro');
        $this->system('master_card', 'Банковская карта Master Card');
        $this->system('qiwi', 'QIWI');
        $this->system('yandex_money', 'Яндекс.Деньги');
        $this->system('contact', 'Система переводов CONTACT');
        $this->system('koronapay', 'Система переводов "Золотая Корона"');
        $this->system('cash', 'Наличные в кассе');
        $this->system('unistream', 'Система переводов Юнистрим');
    }

    protected function system($slug, $name)
    {
        $system = new \App\PaymentSystem;
        $system->slug = $slug;
        $system->name = $name;
        $system->save();
    }
}
