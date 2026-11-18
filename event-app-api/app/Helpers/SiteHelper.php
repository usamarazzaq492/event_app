<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

if (!function_exists('sendMail')) {
  /**
   * Send an HTML email through the configured Laravel mailer (Brevo SMTP).
   * The $headers argument is ignored; kept for backward compatibility.
   */
  function sendMail($emailTo, $subject, $message, $headers = null)
  {
      try {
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
