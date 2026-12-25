<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Repositories\MessageRepository;
use App\Services\Logger;
use App\Services\MailService;
use App\Services\RateLimiter;
use App\Validators\Validator;

final class ContactController extends BaseController
{
    public function submit(Request $request): void
    {
        $ip = $request->ip();
        $limiter = new RateLimiter();
        $rateKey = 'contact:' . $ip;

        if ($limiter->tooManyAttempts($rateKey, 5, 600)) {
            $msg = 'Too many messages sent recently. Please wait a few minutes before sending another.';
            if ($request->expectsJson()) {
                Response::json(['ok' => false, 'error' => $msg], 429);
                return;
            }
            Session::flash('contact_error', $msg);
            Response::redirect('/contact');
            return;
        }

        $validation = Validator::contact($request->all());
        if (!$validation['valid']) {
            if ($request->expectsJson()) {
                Response::json(['ok' => false, 'errors' => $validation['errors']], 422);
                return;
            }
            Session::flash('contact_errors', $validation['errors']);
            Session::flash('contact_old', $validation['data']);
            Response::redirect('/contact');
            return;
        }

        $limiter->hit($rateKey, 5, 600, 600);

        $data = $validation['data'];
        $data['ip_address'] = $ip;
        $data['user_agent'] = $request->userAgent();

        try {
            $repo = new MessageRepository();
            $id = $repo->create($data);

            $mailer = new MailService($this->appConfig['mail'] ?? []);
            $mailer->sendContactNotification($data);

            if ($request->expectsJson()) {
                Response::json(['ok' => true, 'message' => 'Thank you! Your message has been sent.', 'id' => $id], 201);
                return;
            }

            Session::flash('contact_success', 'Thank you! Your message has been received and saved.');
            Response::redirect('/contact');
        } catch (\Throwable $e) {
            Logger::error('Contact submission failed', ['error' => $e->getMessage()]);
            if ($request->expectsJson()) {
                Response::json(['ok' => false, 'error' => 'Unable to save your message right now. Please try again later.'], 500);
                return;
            }
            Session::flash('contact_error', 'Unable to send your message right now. Please try again later.');
            Response::redirect('/contact');
        }
    }
}
