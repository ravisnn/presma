<?php

declare(strict_types=1);

namespace App\Commands;

use CodeIgniter\CLI\CLI;
use CodeIgniter\Commands\Server\Serve as BaseServe;

class Serve extends BaseServe
{
    /**
     * Runs the command with default host 127.0.0.1.
     *
     * The framework default "localhost" resolves to ::1 (IPv6) on this
     * machine, so the PHP built-in server binds IPv6 only and browsers
     * connecting to 127.0.0.1 get ERR_CONNECTION_REFUSED.
     */
    public function run(array $params)
    {
        $php  = CLI::getOption('php') ?? PHP_BINARY;
        $host = CLI::getOption('host') ?? '127.0.0.1';
        $port = (int) (CLI::getOption('port') ?? 8080) + $this->portOffset;

        CLI::write('CodeIgniter development server started on http://' . $host . ':' . $port, 'green');
        CLI::write('Press Control-C to stop.');

        passthru(
            $this->buildServeCommand($php, $host, $port, FCPATH, SYSTEMPATH . 'rewrite.php'),
            $status,
        );

        if ($status !== EXIT_SUCCESS && $this->portOffset < $this->tries) {
            $this->portOffset++;

            $this->run($params);
        }
    }
}
