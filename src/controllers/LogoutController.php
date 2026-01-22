<?php

class LogoutController extends Controller
{
    public function start()
    {
        $_SESSION = null;
        header('Location: /');
        exit;
    }
}
