<?php

use App\Partner;
use Illuminate\Database\Seeder;

class PartnersTableSeeder extends Seeder
{
    protected $paymentSystems = [];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->loan('еКапуста', function(Partner $partner) {
            $partner->image = (string) url('assets/images/logos/ekapusta.jpg');
            $partner->rate = 0.0;
            $partner->min = 100;
            $partner->max = 30000;
            $partner->min_term = 7;
            $partner->max_term = 21;
            $partner->min_age = 18;
            $partner->max_age = 70;

            $this->paymentSystems(['bank_account', 'visa', 'master_card', 'qiwi', 'yandex_money', 'contact', 'koronapay',]);
        });
        $this->loan('Турбозайм', function(Partner $partner) {
            $partner->image = (string) url('assets/images/logos/turbozaim.jpg');
            $partner->rate = 1.0;
            $partner->min = 3000;
            $partner->max = 50000;
            $partner->min_term = 7;
            $partner->max_term = 24 * 7;
            $partner->min_age = 21;
            $partner->max_age = 65;

            $this->paymentSystems(['visa', 'master_card', 'mir', 'yandex_money']);
        });
        $this->loan('Займер', function(Partner $partner) {
            $partner->image = (string) url('assets/images/logos/zaymer.jpg');
            $partner->rate = 1.0;
            $partner->min = 2000;
            $partner->max = 30000;
            $partner->min_term = 7;
            $partner->max_term = 30;
            $partner->min_age = 18;
            $partner->max_age = 75;

            $this->paymentSystems(['visa', 'master_card', 'mir', 'qiwi', 'yandex_money', 'contact', 'koronapay',]);
        });
    }

    protected function partner($type, $name, $callback)
    {
        $partner = new Partner;
        $partner->type = $type;
        $partner->name = $name;
        $partner->link = (string) url('/');
        $callback($partner);
        $partner->save();

        $pivot = [];
        foreach($this->paymentSystems as $slug) {
            $pivot[] = [
                'partner_id' => $partner->id,
                'payment_system_id' => \App\PaymentSystem::query()->where('slug', $slug)->firstOrFail()->id,
            ];
        }
        DB::table('partner_payment_systems')->insert($pivot);
        $this->paymentSystems = [];
    }

    protected function paymentSystems($systems) {
        $this->paymentSystems = $systems;
    }

    protected function loan($name, $callback)
    {
        $this->partner(Partner::TYPE_LOAN, $name, $callback);
    }
}
