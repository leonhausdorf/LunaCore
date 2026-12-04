<?php

/*
 * This file was created by Leon Hausdorf
 * Original Filename: update.php
 * Project: LunaCore
 * Date: 13.03.22
 */

$setup = new Setup();

if(!$setup->isSetup()) {
    header('Location: /setup/');
    die();
}
if(!$setup->isLoggedIn()) {
    header('Location: /setup/login/');
    die();
}

header('Location: ' . $_SERVER['HTTP_REFERER']);