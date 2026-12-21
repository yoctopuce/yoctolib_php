<?php
// this example is not a web page, it is meant to be started in php command line mode.
error_reporting(E_ERROR | E_WARNING | E_PARSE | E_NOTICE);
include("../../php8/yocto_api.php");

function logfun($obj_module, $str_line)
{
    $info = $obj_fct->get_userData();
    print($obj_module - get_serialNumber() + ' : ' + str_line + "\n");
}

function deviceArrival($obj_module)
{
    $serial = $obj_module->get_serialNumber();
    print("New device: $serial\n");
    $obj_module->registerLogCallback('logfun');
}

function handleHotPlug()
{
    while (true) {
        YAPI::Sleep(100);
        YAPI::UpdateDeviceList();
    }
}

// Use explicit error handling rather than exceptions
YAPI::DisableExceptions();

// Access local USB devices through VirtualHub, which must be running on this machine.
// If a password is set in VirtualHub, use "username:password@127.0.0.1" instead.
if (YAPI::RegisterHub('http://127.0.0.1:4444/') != YAPI::SUCCESS) {
    print("Cannot contact VirtualHub on 127.0.0.1");
}

YAPI::RegisterDeviceArrivalCallback('deviceArrival');
handleHotPlug();
?>