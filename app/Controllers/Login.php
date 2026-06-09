<?php

namespace App\Controllers;

use App\Core\MYT_Controller;

class Login extends MYT_Controller
{
    protected $public_page = true;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->user = model('App\Models\User');
    }

    public function login()
    {
        $email    = $this->payload['email'] ?? null;
        $password = $this->payload['password'] ?? null;

        $user = $this->user->select('', ['email' => $email, 'is_deleted' => 0], 1);

        if (empty($user)) {
            return $this->_create_response(FAIL_UNAUTHORIZED, ['message' => 'Unregistered user']);
        }

        if (!password_verify($password, $user->password)) {
            return $this->_create_response(FAIL_UNAUTHORIZED, ['message' => 'Incorrect password']);
        }

        $token        = $this->_generate_token(40);
        $token_expiry = date('Y-m-d H:i:s', strtotime('+9 hours'));

        $this->user->update(['id' => $user->id], [
            'token'        => $token,
            'token_expiry' => $token_expiry,
            'updated_by'   => $user->id,
            'updated_on'   => date('Y-m-d H:i:s'),
        ]);

        $response = [
            'id'           => $user->id,
            'first_name'   => $user->first_name,
            'last_name'    => $user->last_name,
            'email'        => $user->email,
            'role'         => $user->role,
            'token'        => $token,
            'token_expiry' => $token_expiry,
        ];
        return $this->_create_response(SUCCESS, $response);
    }
}