<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

// Alternative with alias 
use Symfony\Component\Validator\Constraints as Assert;


/* If you need to check that the email validation works correctly in the form
	you need to disable the first Chrome input check by open the F12 and empty the type prop from <input type="email"  
*/


// Alternativ with alias "Assert", without a use for each constraints
class ContactDTO
{
	#[NotBlank()]
	#[Length(min:3, max: 200)]
	public $name = '';
	
	#[NotBlank()]
	#[Email()]
	public $email = '';
	
	#[NotBlank()]
	#[Length(min:3, max:200)]
	public $message = '';
}


// Alternativ with alias "Assert", without a use for each constraints
class _ContactDTO
{
		#[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 200)]
    public string $name = '';
		
		#[Assert\NotBlank]
    #[Assert\Email]
    public string $email = '';
    
		#[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 200)]
    public string $message = '';
}