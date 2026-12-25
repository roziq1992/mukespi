<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Base untuk sub-controller di controllers/Accounting/.
 * Sub-controller tidak membuat instance CI_Controller baru; semua layanan
 * (load, db, session, input, model, dll.) didelegasikan ke controller utama.
 */
class Accounting_Subcontroller
{
    protected $ci;

    public function __construct($ci = NULL)
    {
        $this->ci = $ci ? $ci : get_instance();
    }

    public function __get($name)
    {
        return isset($this->ci->$name) ? $this->ci->$name : NULL;
    }

    public function __isset($name)
    {
        return isset($this->ci->$name);
    }

    public function __set($name, $value)
    {
        $this->ci->$name = $value;
    }
}
