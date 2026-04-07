<?php

namespace App\Domain\Exception;

class TooManyRequestsException extends \Exception
{
    public function __construct(

    ){
        parent::__construct('identity.too_many_requests');
    }
}