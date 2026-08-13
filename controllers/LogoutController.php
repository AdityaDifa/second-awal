<?php

SESSION_START();
SESSION_UNSET();
SESSION_DESTROY();

$sendback = [
    'status' => true
];
echo json_encode($sendback);