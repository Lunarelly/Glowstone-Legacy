<?php

declare(strict_types=1);

/**
 *
 *    ____ _                   _
 *  / ___| | _____      _____| |_ ___  _ __   ___
 * | |  _| |/ _ \ \ /\ / / __| __/ _ \| '_ \ / _ \
 * | |_| | | (_) \ V  V /\__ \ || (_) | | | |  __/
 *  \____|_|\___/ \_/\_/ |___/\__\___/|_| |_|\___|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author Glowstone (Lunarelly)
 * @link https://github.com/Lunarelly
 *
 */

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