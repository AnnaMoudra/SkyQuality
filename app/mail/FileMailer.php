<?php

namespace App\Mail;

use Nette\Mail\Mailer;
use Nette\Mail\Message;

/**
 * Development mailer used by the Docker profile.
 * Messages are stored as .eml files instead of being sent externally.
 */
final class FileMailer implements Mailer
{
	public function __construct(private string $directory)
	{
	}

	public function send(Message $mail): void
	{
		if (!is_dir($this->directory)) {
			mkdir($this->directory, 0775, true);
		}

		$file = $this->directory . '/' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.eml';
		if (file_put_contents($file, $mail->generateMessage(), LOCK_EX) === false) {
			throw new \RuntimeException('Unable to store development email.');
		}
	}
}
