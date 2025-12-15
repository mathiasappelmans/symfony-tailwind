<?php

namespace App\Controller;

use App\Demo;
use App\DTO\ContactDTO;
use App\Form\ContactType;
use App\Message\SendEmailMessage;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Messenger\MessageBus;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;

class ContactController extends AbstractController
{
	/* Send email in dev mode with Mailpit with/without Symfony Messenger :
			
			Mailpit:
			-------
    see Readme.md

			If you use Messenger queueing :
			-----------------------------
    - configure messenger.yaml by creating a sync queue   sync: 'sync://' that is commented by default
      framework:
				messenger:
						failure_transport: failed

						transports:
								# https://symfony.com/doc/current/messenger.html#transport-configuration
								async:
										dsn: '%env(MESSENGER_TRANSPORT_DSN)%'
										options:
												use_notify: true
												check_delayed_interval: 60000
										retry_strategy:
												max_retries: 3
												multiplier: 2
								failed: 'doctrine://default?queue_name=failed'
								sync: 'sync://'

						default_bus: messenger.bus.default

						buses:
								messenger.bus.default: []

						routing:
								Symfony\Component\Mailer\Messenger\SendEmailMessage: sync
								Symfony\Component\Notifier\Message\ChatMessage: sync
								Symfony\Component\Notifier\Message\SmsMessage: sync
              

    */

	#[Route('/contact', name: 'contact')]
	public function contact(Request $request, MailerInterface $mailer): Response
	{
		$data = new ContactDTO();

		// test data, default values in the contact form
		/* $data->name = 'John Doe';
		$data->email = 'math.appelmans@gmail.com';
		$data->message = 'some message text...'; */

		$form = $this->createForm(ContactType::class, $data);
		$form->handleRequest($request);
		if ($form->isSubmitted() && $form->isValid()) {

			// WITHOUT Messenger
			// https://symfony.com/doc/current/mailer.html
			$mail = (new TemplatedEmail())
				->to('contact@demo.fr')
				->from($data->email)
				->htmlTemplate('emails/contact.html.twig')
				->subject('demande de contact')
				->context(['data' => $data]);

			try {
				$mailer->send($mail);
			} catch (TransportExceptionInterface $e) {
				// some error prevented the email sending; display an
				// error message or try to resend the message
			}

			// need bootstrap
			$this->addFlash('success', 'Email send successfully !');

			return $this->redirectToRoute('contact');
		}

		return $this->render('contact/contact.html.twig', [
			'form' => $form
		]);
	}

	// Injection custom dependency test
	#[Route('/demo')]
	public function demo(Demo $demo)
	{
		dd($demo);
	}
}
