<?php

function limpiarDato($dato)
{
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

function nombreSeguro($archivo)
{
    return basename($archivo);
}