<?php
defined( "ABSPATH" ) || die( "No access allowed." );


$conditions = false;
/*
* $conditions = true  => FDP disables the plugins selected in this add-on
* $conditions = false => FDP keeps them active
*/

if( function_exists( 'eos_dp_get_current_user' ) ){
    $is_logged = function_exists( 'eos_dp_is_user_logged' )
    ? eos_dp_is_user_logged()
    : ( function_exists( 'is_user_logged_in' ) && is_user_logged_in() );
    $user = eos_dp_get_current_user();
    if( $user ){
        $user_conditions = isset( $user->user_email ) && in_array( $user->user_email,
         array( 
            'test@test.com', 
            'test2@test.com',
        ) );
        $conditions = $is_logged && is_admin() && $user_conditions;
    }
}