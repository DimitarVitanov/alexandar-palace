<?php

namespace App\Mail\Concerns;

use Illuminate\Mail\SendQueuedMailable;

/**
 * Queue job for mailables that declare `public $deleteWhenMissingModels = true`.
 *
 * Laravel reads `deleteWhenMissingModels` from the queued *job* (SendQueuedMailable), not from
 * the mailable it wraps, so the flag on the mailable alone has no effect. AppServiceProvider
 * swaps in this job for those mailables: when a serialized model (e.g. a booking) was deleted
 * before the worker ran, the job is discarded instead of ending up in failed_jobs.
 */
class SendQueuedMailableDeletingWhenMissing extends SendQueuedMailable
{
    public $deleteWhenMissingModels = true;
}
