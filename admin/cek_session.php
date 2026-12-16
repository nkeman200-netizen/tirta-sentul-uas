<?php 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// pemerikasaan user id dan refirect ke login akan dilanjutkan job 2