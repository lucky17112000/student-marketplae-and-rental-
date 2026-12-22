<?php

class AdminRegistration
{
    
    private function test_input($data)
    {
        if (!is_string($data)) {
            return "";
        }

        $data = trim($data);

        return $data;
    }


   
    private function hasSequentialCharacters($value)
    {
        $text = strtolower($value);
        $length = strlen($text);

        for ($i = 0; $i <= $length - 4; $i++) {

            $part = substr($text, $i, 4);

            if (
                preg_match("/^[0-9]{4}$/", $part) ||
                preg_match("/^[a-z]{4}$/", $part)
            ) {

                $first = ord($part[0]);
                $second = ord($part[1]);
                $third = ord($part[2]);
                $fourth = ord($part[3]);

                if (
                    ($second == $first + 1 &&
                     $third == $second + 1 &&
                     $fourth == $third + 1) ||

                    ($second == $first - 1 &&
                     $third == $second - 1 &&
                     $fourth == $third - 1)
                ) {
                    return true;
                }
            }
        }

        return false;
    }



    private function hasWeakPasswordPattern($password)
    {
        $lowerPassword = strtolower($password);

        $commonPatterns = [
            "password",
            "admin",
            "qwerty",
            "welcome",
            "letmein",
            "123456"
        ];

        foreach ($commonPatterns as $pattern) {

            if (strpos($lowerPassword, $pattern) !== false) {
                return true;
            }
        }

        
        if (preg_match("/(.)\\1{3,}/i", $password)) {
            return true;
        }

       
        if ($this->hasSequentialCharacters($password)) {
            return true;
        }

        return false;
    }


    
    public function validate($data)
    {
        $errors = [];


        

        $fullName = isset($data["fullName"])
            ? $this->test_input($data["fullName"]) : "";

        $username = isset($data["username"])
            ? $this->test_input($data["username"]) : "";

        $email = isset($data["email"])
            ? $this->test_input($data["email"]) : "";

        $phone = isset($data["phone"])
            ? $this->test_input($data["phone"]) : "";

        
        $password = isset($data["password"]) &&
                    is_string($data["password"])
            ? $data["password"] : "";

        $confirmPassword = isset($data["confirmPassword"]) &&
                           is_string($data["confirmPassword"])
            ? $data["confirmPassword"] : "";


        

        if (empty($fullName)) {
            $errors["fullName"] = "Full Name is required.";
        }

        if (empty($username)) {
            $errors["username"] = "Username is required.";
        }

        if (empty($email)) {
            $errors["email"] = "Email is required.";
        }

        if (empty($phone)) {
            $errors["phone"] = "Phone number is required.";
        }

        if (empty($password)) {
            $errors["password"] = "Password is required.";
        }

        if (empty($confirmPassword)) {
            $errors["confirmPassword"] =
                "Confirm Password is required.";
        }


       

        if (
            !empty($email) &&
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $errors["email"] =
                "Please enter a valid email address.";
        }


       

        if (
            !empty($phone) &&
            !preg_match("/^01[3-9][0-9]{8}$/", $phone)
        ) {
            $errors["phone"] =
                "Enter a valid 11-digit Bangladeshi phone number.";
        }


        

        if (
            !empty($username) &&
            !preg_match("/^adm_[A-Za-z0-9_]{3,16}$/", $username)
        ) {
            $errors["username"] =
                "Username must start with adm_ followed by 3-16 letters, numbers or underscores.";
        }


        

        if (
            !empty($fullName) &&
            !preg_match(
                "/^[A-Za-z]{2,}(?:\s+[A-Za-z]{2,}){1,3}$/",
                $fullName
            )
        ) {
            $errors["fullName"] =
                "Full Name must contain 2-4 words using English letters only.";
        }


        

        if (!empty($password)) {

            if (
                strlen($password) < 12 || strlen($password) > 72 ||
                !preg_match("/[A-Z]/", $password) ||
                !preg_match("/[a-z]/", $password) ||
                !preg_match("/[0-9]/", $password) ||
                !preg_match("/[^A-Za-z0-9\s]/", $password) ||
                preg_match("/\s/", $password)
            ) {

                $errors["password"] =
                    "Password must contain 12-72 bytes, uppercase, lowercase, number and special character. Spaces are not allowed.";
            }

            else {

                

                $passwordLower = strtolower($password);

                $usernamePart = strtolower(substr($username, 4));

                $emailParts = explode("@", $email);
                $emailPart = strtolower($emailParts[0]);

                $nameParts = preg_split(
                    "/\s+/",
                    strtolower($fullName)
                );

                $containsPersonalInfo = false;


                if (
                    strlen($usernamePart) >= 3 &&
                    strpos($passwordLower, $usernamePart) !== false
                ) {
                    $containsPersonalInfo = true;
                }


                if (
                    strlen($emailPart) >= 3 &&
                    strpos($passwordLower, $emailPart) !== false
                ) {
                    $containsPersonalInfo = true;
                }


                foreach ($nameParts as $part) {

                    if (
                        strlen($part) >= 3 &&
                        strpos($passwordLower, $part) !== false
                    ) {
                        $containsPersonalInfo = true;
                    }
                }


                if ($containsPersonalInfo) {

                    $errors["password"] =
                        "Password must not contain your username, name or email username.";
                }


                

                elseif ($this->hasWeakPasswordPattern($password)) {

                    $errors["password"] =
                        "Weak password! Avoid common words, sequential characters like 1234 or abcd, and repeated characters like aaaa.";
                }
            }
        }


        

        if (
            !empty($password) &&
            !empty($confirmPassword) &&
            strcmp($password, $confirmPassword) !== 0
        ) {
            $errors["confirmPassword"] =
                "Password and Confirm Password do not match.";
        }



        if (
            !isset($data["terms"]) ||
            $data["terms"] !== "on"
        ) {
            $errors["terms"] =
                "You must accept the Terms and Conditions.";
        }


        if (strlen($fullName) > 100) {
            $errors["fullName"] = "Full name must be at most 100 characters.";
        }
        if (strlen($email) > 100) {
            $errors["email"] = "Email must be at most 100 characters.";
        }
        return $errors;
    }
}
