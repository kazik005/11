<?php

namespace App\Console\Commands\Parse;

use App\Parsers\AdmitadComParser;
use Illuminate\Console\Command;

class ParseAdmitadComCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'parse:admitad.com';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Parse admitad.com offers';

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
        $parser = new AdmitadComParser();
        $parser->parse();
    }
}
