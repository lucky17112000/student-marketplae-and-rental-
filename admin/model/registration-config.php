<?php

$adminRegistrationCode = getenv("UNIHUB_ADMIN_CODE");

if (!$adminRegistrationCode) {

    exit("Admin registration code is not configured.");
}
