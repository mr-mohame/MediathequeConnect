<?php

session_start();

// termine la session
session_destroy();

// retourner a la page de login
header('Location: login.php');
exit;