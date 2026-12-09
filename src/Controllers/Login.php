<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repository\UserRepository;
use Framework\Controller;
use Framework\Response;

class Login extends Controller
{
    public function __construct(
        private UserRepository $userRepository
    )
    {
    }

    public function index(): Response
    {
        if ($this->session->get("user")) {
            $this->response->redirect("/");
            return $this->response;
        }

        if ($this->session->get("error")) {
            $error = $this->session->get("error");
            $this->session->remove("error");
            return $this->view("Login/index.mvc.php", ["error" => $error]);
        }
        
        return $this->view("Login/index.mvc.php", ["error" => null]);
    }

    public function check(): Response
    {
        $email = $this->request->post["email"];
        $password = $this->request->post["password"];

        // Here you would typically check the credentials against a database
        if ($user = $this->userRepository->authenticate($email, $password)) {
            $this->session->set("user", $user);
            $this->response->redirect("/");
            return $this->response;;
        } else {
            $this->session->set("error", "Invalid email or password");
            $this->response->redirect("/login",);
            return $this->response;
        }
    }
}
