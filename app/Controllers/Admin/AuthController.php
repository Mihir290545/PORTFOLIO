<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Validators\Validator;

final class AuthController extends AdminBaseController
{
    public function showSetup(Request $request): void
    {
        if ($this->auth->hasAnyAdmin()) {
            Response::redirect('/admin/login');
            return;
        }

        $this->renderAdmin($request, 'admin/setup', [], 'Initial Admin Setup — MIHIR PORTFOLIO', null);
    }

    public function setup(Request $request): void
    {
        if ($this->auth->hasAnyAdmin()) {
            Response::redirect('/admin/login');
            return;
        }

        $name = trim((string) $request->input('name', ''));
        $email = strtolower(trim((string) $request->input('email', '')));
        $password = (string) $request->input('password', '');
        $confirm = (string) $request->input('password_confirmation', '');

        if ($name === '' || mb_strlen($name) < 2) {
            Session::flash('error', 'Please enter a valid administrator name.');
            Response::redirect('/admin/setup');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Please enter a valid email address.');
            Response::redirect('/admin/setup');
            return;
        }

        $pwdError = Validator::strongPassword($password);
        if ($pwdError !== null) {
            Session::flash('error', $pwdError);
            Response::redirect('/admin/setup');
            return;
        }

        if ($password !== $confirm) {
            Session::flash('error', 'Password confirmation does not match.');
            Response::redirect('/admin/setup');
            return;
        }

        $result = $this->auth->createInitialAdmin($name, $email, $password, $request->ip());
        if (!$result['ok']) {
            Session::flash('error', $result['error']);
            Response::redirect('/admin/setup');
            return;
        }

        Session::flash('success', 'Administrator account created. Please sign in.');
        Response::redirect('/admin/login');
    }

    public function showLogin(Request $request): void
    {
        if (!$this->auth->hasAnyAdmin()) {
            Response::redirect('/admin/setup');
            return;
        }

        if ($this->auth->check()) {
            Response::redirect('/admin');
            return;
        }

        $this->renderAdmin($request, 'admin/login', [], 'Admin Login — MIHIR PORTFOLIO', null);
    }

    public function login(Request $request): void
    {
        if (!$this->auth->hasAnyAdmin()) {
            Response::redirect('/admin/setup');
            return;
        }

        $email = (string) $request->input('email', '');
        $password = (string) $request->input('password', '');

        if (trim($email) === '' || $password === '') {
            Session::flash('error', 'Email and password are required.');
            Response::redirect('/admin/login');
            return;
        }

        $result = $this->auth->attemptLogin($email, $password, $request->ip());
        if (!$result['ok']) {
            Session::flash('error', $result['error']);
            Response::redirect('/admin/login');
            return;
        }

        Response::redirect('/admin');
    }

    public function logout(Request $request): void
    {
        $this->auth->logout($request->ip());
        Response::redirect('/admin/login');
    }
}
