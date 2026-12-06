<?php

namespace app\controllers\auth;

use core\Application;
use core\Controller;
use core\Request;
use core\Response;
use core\Auth;
use app\models\User;
use app\models\Agent;

class AuthController extends Controller
{
    public string $layout = 'auth';

    public function login(Request $request)
    {
        if (!Auth::isGuest()) {
            return Application::$app->response->redirect($this->getDashboardByType());
        }

        if ($request->isPost()) {
            $data = $request->getBody();
            $email = $data['email'] ?? '';
            $password = $data['password'] ?? '';
            $type = $data['type'] ?? 'user';

            if (Auth::attempt($email, $password, $type)) {
                $user = Auth::user();
                
                if ($user->status == 0) {
                    Auth::logout();
                    Application::$app->session->setFlash('error', 'Your account has been deactivated.');
                    return Application::$app->response->redirect('/auth/signin');
                }
                
                if ($user->status == 2) {
                    Auth::logout();
                    Application::$app->session->setFlash('error', 'Your account is marked for deletion.');
                    return Application::$app->response->redirect('/auth/signin');
                }

                if (!$user->email_verified_at) {
                    Application::$app->session->set('verify_email', $user->email);
                    Application::$app->session->set('verify_type', $type);
                    Auth::logout();

                    $chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
                    $otp = substr(str_shuffle(str_repeat($chars, 5)), 0, 7);

                    $user->otp_code = $otp;
                    $user->otp_expires_at = date('Y-m-d H:i:s', strtotime('+10 minutes'));
                    $user->save();
                    $this->sendOtpEmail($user);

                    return Application::$app->response->redirect('/auth/verify');
                }
                $user->last_seen = date('Y-m-d H:i:s');
                $user->save();

                return Application::$app->response->redirect($this->getDashboardByType());
            }

            Application::$app->session->setFlash('error', 'Invalid email or password');
            return Application::$app->response->redirect('/auth/signin');
        }

        return $this->render('auth/signin');
    }

    public function register(Request $request)
    {
        if (!Auth::isGuest()) {
            return Application::$app->response->redirect($this->getDashboardByType());
        }

        if ($request->isPost()) {
            $data = $request->getBody();
            $type = $data['type'] ?? 'user';

            $model = $type === 'agent' ? new Agent() : new User();
            $model->loadData($data);

            if ($model->validate()) {
                $chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
                $otp = substr(str_shuffle(str_repeat($chars, 5)), 0, 7);

                $model->otp_code = $otp;
                $model->otp_expires_at = date('Y-m-d H:i:s', strtotime('+10 minutes'));

                if ($model->save()) {
                    Application::$app->session->set('verify_email', $model->email);
                    Application::$app->session->set('verify_type', $type);
                    Application::$app->session->setFlash('success', 'Registration successful! Please verify your email with the OTP sent.');

                    $this->sendOtpEmail($model);

                    return Application::$app->response->redirect('/auth/verify');
                }
            }

            return $this->render('auth/signup', [
                'model' => $model,
                'type' => $type
            ]);
        }

        return $this->render('auth/signup', [
            'model' => new User(),
            'type' => $request->getBody()['type'] ?? 'user'
        ]);
    }

    public function verify(Request $request)
    {
        $email = Application::$app->session->get('verify_email');
        $type = Application::$app->session->get('verify_type') ?? 'user';

        if (!$email) {
            return Application::$app->response->redirect('/auth/signin');
        }

        if ($request->isPost()) {
            $otp = strtoupper(trim($request->getBody()['otp'] ?? ''));
            $class = $type === 'agent' ? Agent::class : User::class;
            $user = $class::findOne(['email' => $email]);

            if ($user && $user->otp_code === $otp) {
                if (strtotime($user->otp_expires_at) > time()) {
                    $user->email_verified_at = date('Y-m-d H:i:s');
                    $user->otp_code = null;
                    $user->otp_expires_at = null;
                    $user->save();

                    // Send Welcome Email
                    $this->sendWelcomeEmail($user);

                    Auth::login($user, $type);

                    $user->last_seen = date('Y-m-d H:i:s');
                    $user->save();

                    Application::$app->session->remove('verify_email');

                    Application::$app->session->setFlash('success', 'Email verified successfully!');
                    return Application::$app->response->redirect($this->getDashboardByType());
                } else {
                    $error = 'OTP has expired. Please request a new one.';
                }
            } else {
                $error = 'Invalid OTP code.';
            }

            Application::$app->session->setFlash('error', $error ?? 'Invalid OTP code.');
            return Application::$app->response->redirect('/auth/verify');
        }

        return $this->render('auth/verify', ['email' => $email]);
    }

    public function resendOtp(Request $request)
    {
        $email = Application::$app->session->get('verify_email');
        $type = Application::$app->session->get('verify_type') ?? 'user';

        if (!$email) {
            return Application::$app->response->redirect('/auth/signin');
        }

        $class = $type === 'agent' ? Agent::class : User::class;
        $user = $class::findOne(['email' => $email]);

        if ($user) {
            $chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $otp = substr(str_shuffle(str_repeat($chars, 5)), 0, 7);

            $user->otp_code = $otp;
            $user->otp_expires_at = date('Y-m-d H:i:s', strtotime('+10 minutes'));
            $user->save();

            $this->sendOtpEmail($user);
            Application::$app->session->setFlash('success', 'A new OTP has been sent to your email.');
        }

        return Application::$app->response->redirect('/auth/verify');
    }

    private function sendOtpEmail(User|Agent $user)
    {
        $otp = $user->otp_code;
        $email = $user->email;

        try {
            $content = '<p style="margin: 0 0 16px 0;">' .
                'Nestly received a request to use ' .
                '<span style="color: #6C3BFF; font-weight: 600;">' . $email . '</span> ' .
                'to set up your account.' .
                '</p>' .
                '<p style="margin: 0 0 16px 0;">Use this code to finish setting up your account:</p>' .
                '<div style="font-size: 48px; text-align: center; font-weight: 800; padding: 20px 0; letter-spacing: 0.2em; color: #6C3BFF;">' . $otp . '</div>' .
                '<p style="margin: 16px 0 0 0;">This code will expire in 10 minutes.</p>';

            Application::$app->mailer->sendBranded(
                $email,
                'Nestly - Verify your Email',
                'Verify your Email',
                $content,
                'Verify Account',
                Application::$app->config['app_url'] . '/auth/verify'
            );
        } catch (\Exception $e) {
            error_log("OTP Email Error: " . $e->getMessage());
        }
    }

    private function sendWelcomeEmail(User|Agent $user)
    {
        $email = $user->email;
        $firstName = $user->first_name;

        try {
            $content = '<p style="margin: 0 0 16px 0;">' .
                'Hi ' . $firstName . ', welcome to Nestly! We\'re thrilled to have you join our community.' .
                '</p>' .
                '<p style="margin: 0 0 16px 0;">' .
                'Nestly is designed to make your housing search and roommate matching experience seamless, safe, and stress-free.' .
                '</p>' .
                '<p style="margin: 0 0 16px 0;">' .
                'Here are a few things you can do to get started:' .
                '</p>' .
                '<ul style="margin: 0 0 16px 0; padding-left: 20px; color: #475569;">' .
                '<li style="margin-bottom: 8px;">Complete your profile to get better roommate matches.</li>' .
                '<li style="margin-bottom: 8px;">Browse verified listings in your favorite neighborhoods.</li>' .
                '<li style="margin-bottom: 8px;">Fund your wallet for quick application and fee payments.</li>' .
                '</ul>' .
                '<p style="margin: 16px 0 0 0;">If you have any questions, our support team is always here to help.</p>';

            Application::$app->mailer->sendBranded(
                $email,
                'Welcome to Nestly! 🏠',
                'Welcome to Nestly',
                $content,
                'Go to Dashboard',
                Application::$app->config['app_url'] . '/me/dashboard'
            );
        } catch (\Exception $e) {
            error_log("Welcome Email Error: " . $e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return Application::$app->response->redirect('/');
    }

    public function forgotPassword(Request $request)
    {
        if ($request->isPost()) {
            $email = $request->getBody()['email'] ?? '';

            // Check both User and Agent
            $user = User::findOne(['email' => $email]);
            $isAgent = false;

            if (!$user) {
                $user = Agent::findOne(['email' => $email]);
                $isAgent = true;
            }

            if ($user) {
                $token = bin2hex(random_bytes(32));
                $user->reset_password_token = $token;
                $user->reset_token_expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));
                $user->save();

                $this->sendResetEmail($user, $token);
            }

            // Always show success message for security (don't reveal if email exists)
            Application::$app->session->setFlash('success', 'Password reset link has been sent to your email.');
            return Application::$app->response->redirect('/auth/forgot-password');
        }

        return $this->render('auth/forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $token = $request->getBody()['token'] ?? '';
        if (!$token) {
            Application::$app->session->setFlash('error', 'Invalid or missing reset token.');
            return Application::$app->response->redirect('/auth/signin');
        }

        // Find user by token
        $user = User::findOne(['reset_password_token' => $token]);
        $type = 'user';

        if (!$user) {
            $user = Agent::findOne(['reset_password_token' => $token]);
            $type = 'agent';
        }

        if (!$user || strtotime($user->reset_token_expires_at) < time()) {
            Application::$app->session->setFlash('error', 'Reset token has expired or is invalid.');
            return Application::$app->response->redirect('/auth/signin');
        }

        if ($request->isPost()) {
            $data = $request->getBody();
            $password = $data['password'] ?? '';
            $confirmPassword = $data['confirmPassword'] ?? '';

            if (strlen($password) < 8) {
                Application::$app->session->setFlash('error', 'Password must be at least 8 characters long.');
                return $this->render('auth/reset-password', ['token' => $token]);
            }

            if ($password !== $confirmPassword) {
                Application::$app->session->setFlash('error', 'Passwords do not match.');
                return $this->render('auth/reset-password', ['token' => $token]);
            }

            $user->password = password_hash($password, PASSWORD_DEFAULT);
            $user->reset_password_token = null;
            $user->reset_token_expires_at = null;
            $user->save();

            Application::$app->session->setFlash('success', 'Your password has been reset successfully. You can now sign in.');
            return Application::$app->response->redirect('/auth/signin');
        }

        return $this->render('auth/reset-password', ['token' => $token]);
    }

    private function sendResetEmail(User|Agent $user, string $token)
    {
        $email = $user->email;
        $firstName = $user->first_name;
        $resetLink = Application::$app->config['app_url'] . '/auth/reset-password?token=' . $token;

        try {
            $content = '<p style="margin: 0 0 16px 0;">Hi ' . $firstName . ',</p>' .
                '<p style="margin: 0 0 16px 0;">We received a request to reset your Nestly account password.</p>' .
                '<p style="margin: 0 0 16px 0;">Click the button below to choose a new password. This link will expire in 1 hour.</p>' .
                '<div style="text-align: center; padding: 20px 0;">' .
                '<a href="' . $resetLink . '" style="background-color: #6C3BFF; color: white; padding: 14px 28px; text-decoration: none; border-radius: 8px; font-weight: 700; display: inline-block;">Reset Password</a>' .
                '</div>' .
                '<p style="margin: 16px 0 0 0;">If you didn\'t request this, you can safely ignore this email.</p>';

            Application::$app->mailer->sendBranded(
                $email,
                'Nestly - Reset your Password',
                'Reset your Password',
                $content,
                'Reset Password',
                $resetLink
            );
        } catch (\Exception $e) {
            error_log("Reset Email Error: " . $e->getMessage());
        }
    }

    private function getDashboardByType()
    {
        $type = Auth::type();
        return match ($type) {
            'agent' => '/agent/dashboard',
            'admin' => '/manage/dashboard',
            default => '/me/dashboard',
        };
    }
}
