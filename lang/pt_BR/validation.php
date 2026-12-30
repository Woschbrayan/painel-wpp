<?php

// Only the rules used by this application. Others fall back to English.
return [
    'between' => ['numeric' => 'O campo :attribute deve ficar entre :min e :max.'],
    'boolean' => 'O campo :attribute deve ser verdadeiro ou falso.',
    'confirmed' => 'A confirmação do campo :attribute não confere.',
    'current_password' => 'A senha está incorreta.',
    'email' => 'O campo :attribute deve ser um e-mail válido.',
    'enum' => 'O valor escolhido em :attribute não é válido.',
    'extensions' => 'O campo :attribute deve ter uma destas extensões: :values.',
    'file' => 'O campo :attribute deve ser um arquivo.',
    'in' => 'O valor escolhido em :attribute não é válido.',
    'integer' => 'O campo :attribute deve ser um número inteiro.',
    'lowercase' => 'O campo :attribute deve estar em letras minúsculas.',
    'max' => [
        'file' => 'O campo :attribute não pode passar de :max kilobytes.',
        'string' => 'O campo :attribute não pode passar de :max caracteres.',
    ],
    'min' => ['string' => 'O campo :attribute deve ter pelo menos :min caracteres.'],
    'regex' => 'O formato do campo :attribute não é válido.',
    'required' => 'Preencha o campo :attribute.',
    'required_if_accepted' => 'Preencha o campo :attribute.',
    'string' => 'O campo :attribute deve ser um texto.',
    'unique' => 'Este valor de :attribute já está em uso.',
    'uploaded' => 'Não foi possível enviar o campo :attribute.',
    'url' => 'O campo :attribute deve ser uma URL válida.',

    'attributes' => [
        'caption' => 'legenda',
        'current_password' => 'senha atual',
        'delay' => 'duração',
        'email' => 'e-mail',
        'file' => 'arquivo',
        'instance' => 'instância',
        'message' => 'mensagem',
        'name' => 'nome',
        'number' => 'destinatário',
        'password' => 'senha',
        'status' => 'presença',
        'type' => 'tipo',
        'webhook_url' => 'URL do webhook',
    ],
];
