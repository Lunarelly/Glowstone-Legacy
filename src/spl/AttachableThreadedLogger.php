<?php

declare(strict_types=1);

abstract class AttachableThreadedLogger extends ThreadedLogger
{

    protected ?ThreadedLoggerAttachment $attachment = null;

    public function removeAttachment(ThreadedLoggerAttachment $attachment): void
    {
        if ($this->attachment instanceof ThreadedLoggerAttachment) {
            if ($this->attachment === $attachment) {
                $this->attachment = null;
                foreach ($attachment->getAttachments() as $attachment) {
                    $this->addAttachment($attachment);
                }
            }
        }
    }

    /**
     * @return ThreadedLoggerAttachment[]
     */
    public function getAttachments(): array
    {
        $attachments = [];
        if ($this->attachment instanceof ThreadedLoggerAttachment) {
            $attachments[] = $this->attachment;
            $attachments += $this->attachment->getAttachments();
        }

        return $attachments;
    }

    public function addAttachment(ThreadedLoggerAttachment $attachment): void
    {
        if ($this->attachment instanceof ThreadedLoggerAttachment) {
            $this->attachment->addAttachment($attachment);
        } else {
            $this->attachment = $attachment;
        }
    }

    public function removeAttachments(): void
    {
        if ($this->attachment instanceof ThreadedLoggerAttachment) {
            $this->attachment->removeAttachments();
            $this->attachment = null;
        }
    }
}