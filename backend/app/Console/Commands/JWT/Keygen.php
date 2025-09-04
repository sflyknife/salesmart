<?php

namespace App\Console\Commands\JWT;

use Illuminate\Console\Command;

class Keygen extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jwt:keygen';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate JWT secret keys';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!file_exists(base_path('.env'))) {
            $this->error('No .env file found in the root directory');
            return;
        }

        if (env('JWT_SECRET')) {
            $this->error('JWT_SECRET already exists in the .env file');
            return;
        }

        if (env('JWT_REFRESH_SECRET')) {
            $this->error('JWT_REFRESH_SECRET already exists in the .env file');
            return;
        }

        $jwtSecret        = base64_encode(random_bytes(32));
        $jwtRefreshSecret = base64_encode(random_bytes(32));

        $file = fopen(base_path('.env'), 'a');
        fwrite($file, PHP_EOL . "JWT_SECRET=base64:$jwtSecret" . PHP_EOL);
        fwrite($file, "JWT_REFRESH_SECRET=base64:$jwtRefreshSecret" . PHP_EOL);

        if (!env('JWT_ISS')) {
            fwrite($file, "JWT_ISS=sale-smart" . PHP_EOL);
        }

        if (!env('JWT_ALG')) {
            fwrite($file, "JWT_ALG=HS256" . PHP_EOL);
        }

        if (!env('JWT_ACCESS_TOKEN_TTL')) {
            fwrite($file, "JWT_ACCESS_TOKEN_TTL=" . (15 * 60) . '# 15mins' . PHP_EOL);
        }

        if (!env('JWT_REFRESH_TOKEN_TTL')) {
            fwrite($file, "JWT_REFRESH_TOKEN_TTL=" . (7 * 24 * 3600) . '# 7days' . PHP_EOL);
        }

        fclose($file);

        $this->info('JWT_SECRET and JWT_REFRESH_SECRET have been generated and added to the .env file');
    }
}
