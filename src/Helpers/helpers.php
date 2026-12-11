<?php

if (!function_exists('payluy')) {
    /**
     * Get the PayLuy client instance.
     */
    function payluy(): \PayLuy\Khqr\PayLuyClient
    {
        return app('payluy');
    }
}
