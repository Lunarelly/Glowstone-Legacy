<?php

declare(strict_types=1);

use pmmp\thread\ThreadSafe;

abstract class ThreadedLoggerAttachment extends ThreadSafe implements LoggerAttachment
{
    /** @var ThreadedLoggerAttachment */
    protected $attachment = null;

    /**
     * @param mixed $level
     * @param string $message
     */
    final public function call($level, $message)
    {
        $this->log($level, $message);
        if ($this->attachment instanceof ThreadedLoggerAttachment) {
            $this->attachment->call($level, $message);
        }
    }

    /**
     * @param ThreadedLoggerAttachment $attachment
     */
    public function removeAttachment(ThreadedLoggerAttachment $attachment)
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
    public function getAttachments()
    {
        $attachments = [];
        if ($this->attachment instanceof ThreadedLoggerAttachment) {
            $attachments[] = $this->attachment;
            $attachments += $this->attachment->getAttachments();
        }

        return $attachments;
    }

    /**
     * @param ThreadedLoggerAttachment $attachment
     */
    public function addAttachment(ThreadedLoggerAttachment $attachment)
    {
        if ($this->attachment instanceof ThreadedLoggerAttachment) {
            $this->attachment->addAttachment($attachment);
        } else {
            $this->attachment = $attachment;
        }
    }

    public function removeAttachments()
    {
        if ($this->attachment instanceof ThreadedLoggerAttachment) {
            $this->attachment->removeAttachments();
            $this->attachment = null;
        }
    }
}