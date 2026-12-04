<?php

namespace App\Console\Commands;

use App\Traits\Notificator;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Number;

class MonthlySummary extends Command
{
    use Notificator;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:monthly-summary';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $startOfmonth = DB::table('assets_increment')
            ->where('date', now()->subDay()->startOfMonth())
            ->get();

        $endOfmonth = DB::table('assets_increment')
            ->where('date', now()->subDay()->endOfMonth())
            ->get();

        if (!$startOfmonth && !$endOfmonth) {
            return;
        }

        $totalStart = $startOfmonth->sum('amount');
        $totalEnd   = $endOfmonth->sum('amount');
        $difference = Number::currency($totalStart - $totalEnd);

        $this->sendNotification(
            sprintf(
                "Amount start of month: {$totalStart}\n".
                "Amount end of month: {$totalEnd}\n".
                "Amount saved last month: <b>{$difference} MXN</b>"
            ),
            "HTML"
        );
    }
}
