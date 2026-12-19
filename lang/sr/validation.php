<?php

/*
 * Poruke validacije na srpskom (samo pravila koja aplikacija koristi).
 * Za pravila koja ovde nisu navedena koristi se engleski tekst (fallback).
 */
return [
    'after' => 'Polje :attribute mora biti datum posle :date.',
    'confirmed' => 'Potvrda polja :attribute se ne poklapa.',
    'current_password' => 'Lozinka nije ispravna.',
    'date' => 'Polje :attribute mora biti ispravan datum.',
    'email' => 'Polje :attribute mora biti ispravna adresa e-pošte.',
    'exists' => 'Izabrana vrednost polja :attribute nije ispravna.',
    'in' => 'Izabrana vrednost polja :attribute nije ispravna.',
    'integer' => 'Polje :attribute mora biti ceo broj.',
    'lowercase' => 'Polje :attribute mora biti napisano malim slovima.',
    'max' => [
        'numeric' => 'Polje :attribute ne sme biti veće od :max.',
        'string' => 'Polje :attribute ne sme imati više od :max karaktera.',
    ],
    'min' => [
        'numeric' => 'Polje :attribute mora biti najmanje :min.',
        'string' => 'Polje :attribute mora imati najmanje :min karaktera.',
    ],
    'password' => [
        'letters' => 'Polje :attribute mora sadržati bar jedno slovo.',
        'mixed' => 'Polje :attribute mora sadržati bar jedno veliko i jedno malo slovo.',
        'numbers' => 'Polje :attribute mora sadržati bar jedan broj.',
        'symbols' => 'Polje :attribute mora sadržati bar jedan simbol.',
        'uncompromised' => 'Uneta lozinka se pojavila u curenju podataka. Izaberite drugu.',
    ],
    'required' => 'Polje :attribute je obavezno.',
    'string' => 'Polje :attribute mora biti tekst.',
    'unique' => 'Vrednost polja :attribute je već zauzeta.',

    'attributes' => [
        'name' => 'naziv',
        'email' => 'e-pošta',
        'password' => 'lozinka',
        'capacity' => 'kapacitet',
        'description' => 'opis',
        'training_type_id' => 'tip treninga',
        'room_id' => 'sala',
        'trainer_id' => 'trener',
        'starts_at' => 'početak',
        'ends_at' => 'kraj',
        'status' => 'status',
        'training_session_id' => 'termin',
    ],
];
