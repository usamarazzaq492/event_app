<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

if (!function_exists('sendMail')) {
  /**
   * Send an HTML email via Brevo HTTPS REST API (when BREVO_API_KEY is set or
   * MAIL_PASSWORD is a Brevo v3 API key starting with "xkeysib-"), or fall
   * back to Laravel's configured SMTP mailer.
   * The $headers argument is ignored; kept for backward compatibility.
   */
  function sendMail($emailTo, $subject, $message, $headers = null)
  {
      try {
          $brevoApiKey = env('BREVO_API_KEY');
          if (empty($brevoApiKey)) {
              $mailPassword = config('mail.mailers.smtp.password');
              if (is_string($mailPassword) && str_starts_with($mailPassword, 'xkeysib-')) {
                  $brevoApiKey = $mailPassword;
              }
          }

          if (!empty($brevoApiKey)) {
              $response = Http::timeout(15)->withHeaders([
                  'api-key' => $brevoApiKey,
                  'accept' => 'application/json',
              ])->post('https://api.brevo.com/v3/smtp/email', [
                  'sender' => [
                      'name' => config('mail.from.name') ?: 'EventGo',
                      'email' => config('mail.from.address') ?: 'noreply@eventgo-live.com',
                  ],
                  'to' => [
                      ['email' => $emailTo],
                  ],
                  'subject' => $subject,
                  'htmlContent' => $message,
              ]);

              if ($response->successful()) {
                  return true;
              }

              Log::error('Mail send failed (Brevo API)', [
                  'to' => $emailTo,
                  'status' => $response->status(),
                  'body' => $response->body(),
              ]);
              return false;
          }

          Mail::html($message, function ($mail) use ($emailTo, $subject) {
              $mail->to($emailTo)->subject($subject);
          });
          return true;
      } catch (\Throwable $e) {
          Log::error('Mail send failed', ['to' => $emailTo, 'error' => $e->getMessage()]);
          return false;
      }
  }
}
