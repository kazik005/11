<?php

namespace App\Console\Commands\Partners;

use App\Parsers\AdmitadComParser;
use App\Parsers\LeadsSuParser;
use App\Partner;
use Illuminate\Console\Command;

class PartnersUpdateStatusCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'partners:update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update partners status';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $this->disablePartnersWithoutLinks();
        $this->updateLeadsSuPartners();
        $this->updateAdmitadComPartners();
    }

    public function disablePartnersWithoutLinks()
    {
        Partner::query()
            ->where('link', '=', null)
            ->update([
                'is_active' => false,
            ]);
    }

    public function updateLeadsSuPartners()
    {
        $parser = new LeadsSuParser();
        $parser->updateStatuses();
    }

    public function updateAdmitadComPartners()
    {
        $parser = new AdmitadComParser();
        $parser->updateStatuses();
    }
}
