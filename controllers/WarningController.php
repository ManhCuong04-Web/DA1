<?php
require_once __DIR__ . '/../models/Warning.php';

class WarningController
{
    public function inbox()
    {
        if (!isset($_SESSION['user'])) {
            header("Location: " . ROOT_URL . "?ctl=login");
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $warningModel = new Warning();
        $warnings = $warningModel->getByUserId($userId);

        include ROOT_DIR . 'views/clients/user/warning_inbox.php';
    }
}
