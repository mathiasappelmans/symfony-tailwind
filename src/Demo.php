<?php

namespace App;

use Symfony\Component\Mailer\MailerInterface;

class Demo
{
	public function __construct(private MailerInterface $mailer, private string $key)
	{
	
	}
}