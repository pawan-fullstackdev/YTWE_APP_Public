<?php

return [
    // ID of the FREE trial plan (1 session, 7 days, price 0).
    // Set this in .env, e.g. PLANS_FREE_TRIAL_PLAN_ID=5
    'free_trial_plan_id' => env('PLANS_FREE_TRIAL_PLAN_ID'),

    // ID of the PAID trial plan (e.g. 3 sessions, 7 days, price 99).
    // Set this in .env, e.g. PLANS_PAID_TRIAL_PLAN_ID=6
    'paid_trial_plan_id' => env('PLANS_PAID_TRIAL_PLAN_ID'),
];
