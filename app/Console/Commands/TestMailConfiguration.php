<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestMailConfiguration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:test {email? : The email address to send test mail to}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test mail configuration by sending a test email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email') ?? config('mail.from.address');

        if (!$email) {
            $this->error('No email address provided and MAIL_FROM_ADDRESS is not set in .env');
            return 1;
        }

        $this->info('Testing mail configuration...');
        $this->info('Mail Driver: ' . config('mail.default'));
        $this->info('Mail Host: ' . config('mail.mailers.smtp.host'));
        $this->info('Mail Port: ' . config('mail.mailers.smtp.port'));
        $this->info('Mail Encryption: ' . config('mail.mailers.smtp.encryption'));
        $this->info('Mail Username: ' . config('mail.mailers.smtp.username'));
        $this->info('Mail From Address: ' . config('mail.from.address'));
        $this->info('Mail From Name: ' . config('mail.from.name'));
        $this->newLine();

        try {
            $this->info("Sending test email to: {$email}");
            
            Mail::raw('This is a test email from ' . config('app.name') . '. If you received this, your mail configuration is working correctly!', function ($message) use ($email) {
                $message->to($email)
                    ->subject('Test Email - ' . config('app.name'));
            });

            $this->newLine();
            $this->info('✅ Test email sent successfully!');
            $this->info('Please check your inbox at: ' . $email);
            $this->newLine();
            $this->warn('Note: If you don\'t see the email:');
            $this->warn('1. Check your spam/junk folder');
            $this->warn('2. Verify your SMTP credentials in .env file');
            $this->warn('3. Check if your email provider allows SMTP access');
            $this->warn('4. Review Laravel logs at storage/logs/laravel.log');

            return 0;
        } catch (\Exception $e) {
            $this->newLine();
            $this->error('❌ Failed to send test email!');
            $this->error('Error: ' . $e->getMessage());
            $this->newLine();
            $this->warn('Common issues:');
            $this->warn('1. Incorrect SMTP credentials (username/password)');
            $this->warn('2. Wrong SMTP host or port');
            $this->warn('3. Incorrect encryption type (ssl/tls)');
            $this->warn('4. Firewall blocking SMTP port');
            $this->warn('5. Email provider requires app-specific password');
            $this->newLine();
            $this->info('Current configuration:');
            $this->info('MAIL_HOST=' . config('mail.mailers.smtp.host'));
            $this->info('MAIL_PORT=' . config('mail.mailers.smtp.port'));
            $this->info('MAIL_ENCRYPTION=' . config('mail.mailers.smtp.encryption'));
            $this->info('MAIL_USERNAME=' . config('mail.mailers.smtp.username'));

            return 1;
        }
    }
}
