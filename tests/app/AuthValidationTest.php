<?php

namespace Tests\App;

use CodeIgniter\Test\CIUnitTestCase;

final class AuthValidationTest extends CIUnitTestCase
{
    public function testRegistrationValidationFails(): void
    {
        $validation = \Config\Services::validation(null, false);

        $data = [
            'username' => 'ab',
            'email'    => 'not-an-email',
            'password' => 'short',
        ];

        $rules = [
            'username' => 'required|min_length[3]|max_length[50]',
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[8]',
        ];

        $validation->setRules($rules);
        $passed = $validation->run($data);

        $this->assertFalse($passed);
    }

    public function testRegistrationValidationPasses(): void
    {
        $validation = \Config\Services::validation(null, false);

        $data = [
            'username' => 'validuser',
            'email'    => 'user@example.com',
            'password' => 'password123',
        ];

        $rules = [
            'username' => 'required|min_length[3]|max_length[50]',
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[8]',
        ];

        $validation->setRules($rules);

        $this->assertTrue($validation->run($data));
    }
}
