<?php

namespace App\Services;

use App\Models\EmailTemplate;
use App\Models\Setting;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Settings that hold the hotel's own address, used when no recipient list is configured.
     */
    protected const HOTEL_EMAIL_SETTINGS = ['hotel_email', 'contact_email', 'email', 'booking_email'];

    /**
     * Normalise a recipients value (array, JSON, or comma/semicolon/newline separated string)
     * into a unique list of valid email addresses.
     */
    public static function normaliseEmails(mixed $value): array
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            $value = is_array($decoded) ? $decoded : preg_split('/[\s,;]+/', $value);
        }

        if (! is_array($value)) {
            return [];
        }

        $emails = [];

        array_walk_recursive($value, function ($item) use (&$emails) {
            foreach (preg_split('/[\s,;]+/', (string) $item) as $email) {
                $email = strtolower(trim($email));

                if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $emails[] = $email;
                }
            }
        });

        return array_values(array_unique($emails));
    }

    /**
     * Recipients stored in a setting (e.g. congress_contact_emails), or [] when not configured.
     */
    public static function getSettingRecipients(string $settingKey): array
    {
        return self::normaliseEmails(Setting::where('key', $settingKey)->value('value'));
    }

    /**
     * Comma separated recipients for an admin "email recipients" input.
     */
    public static function recipientsAsString(string $settingKey): string
    {
        return implode(', ', self::getRecipients($settingKey));
    }

    /**
     * The hotel's own address from settings, falling back to the mail "from" address.
     */
    public static function getHotelEmails(): array
    {
        foreach (self::HOTEL_EMAIL_SETTINGS as $key) {
            $emails = self::getSettingRecipients($key);

            if ($emails) {
                return $emails;
            }
        }

        return self::normaliseEmails(config('mail.from.address'));
    }

    public static function getAdminEmails(): array
    {
        return self::getSettingRecipients('admin_notification_emails') ?: self::getHotelEmails();
    }

    public static function getTemplateRecipients(string $templateKey): array
    {
        $template = EmailTemplate::where('key', $templateKey)->first();

        return ($template ? self::normaliseEmails($template->recipient_emails) : []) ?: self::getAdminEmails();
    }

    /**
     * Recipients for a feature-specific setting (e.g. tennis_booking_emails), falling back to the
     * email-template recipients (when a template key is given), then admin and hotel emails.
     */
    public static function getRecipients(string $settingKey, ?string $templateKey = null): array
    {
        $emails = self::getSettingRecipients($settingKey);

        if ($emails) {
            return $emails;
        }

        return $templateKey ? self::getTemplateRecipients($templateKey) : self::getAdminEmails();
    }

    /**
     * Queue one copy of the mailable per admin recipient.
     */
    public static function notifyAdmins(Mailable $mailable, ?string $templateKey = null): void
    {
        $emails = $templateKey ? self::getTemplateRecipients($templateKey) : self::getAdminEmails();

        self::notifyRecipients($emails, $mailable);
    }

    /**
     * Queue one message per recipient. The mailable is cloned for every address because
     * PendingMail appends recipients to the instance it is given; re-using the same instance
     * would send the 2nd message to two people, the 3rd to three, and so on.
     */
    public static function notifyRecipients(array $emails, Mailable $mailable): void
    {
        foreach (array_unique($emails) as $email) {
            try {
                Mail::to($email)->queue(clone $mailable);
            } catch (\Throwable $e) {
                Log::error('Failed to queue admin notification to '.$email.': '.$e->getMessage());
            }
        }
    }

    public static function notifyGuest(string $email, Mailable $mailable): void
    {
        try {
            Mail::to($email)->queue($mailable);
        } catch (\Throwable $e) {
            Log::error('Failed to queue guest notification to '.$email.': '.$e->getMessage());
        }
    }
}
