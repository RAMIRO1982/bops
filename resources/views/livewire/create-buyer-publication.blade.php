<?php

use function Livewire\Volt\{state, rules};

state(['post', 'showModal' => false]);

rules(['post' => 'required|min:6|max:255']);

$save = function () {
    $this->validate();

    $this->dispatch('post-buyer-publication');

    auth()->user()->publications()->create([
        'content' => $this->post,
    ]);

    $this->post = '';
    $this->showModal = false;
};
?>

<div>
    <flux:modal name="show-create-publication-modal" wire:model.self="showModal" class="space-y-6">
        <div class="mt-5">
            <flux:heading size="xl">{{ __('Ask the community a question, for example:') }}</flux:heading>
            <flux:subheading>{{ __('Can you give me opinions or references about this supplier?') }}</flux:subheading>
            <flux:subheading class="mt-1">{{ __('Does anyone have a contact for this supplier?') }}</flux:subheading>
            <flux:subheading class="mt-1">{{ __('How to evaluate suppliers of...?') }}</flux:subheading>
            <div class="flex flex-row space-x-1 mt-1">
                <flux:subheading>{{ __('If you need a supplier recommendation, request it') }}</flux:subheading>
                <x-button size="xs" type="button"
                          x-on:click="loading = true; $wire.showModal=false; $dispatch('show-supplier-request-modal')">
                    {{ __('here') }}
                </x-button>
            </div>
        </div>
        <div>
            <flux:heading size="xl">{{ __('Share information, for example:') }}</flux:heading>
            <flux:subheading>{{ __('Good practices for managing contracts...') }}</flux:subheading>
            <flux:subheading class="mt-1">{{ __('I have a job offer') }}</flux:subheading>
        </div>
        <flux:input wire:model="post" :placeholder="__('How to negotiate with technology suppliers?')" autofocus />
        <flux:error name="post" />
        <div class="flex flex-row justify-end items-center space-x-2">
            <x-secondary-button wire:click="$set('showModal', false)">{{ __('Close') }}</x-secondary-button>
            <x-button type="submit" wire:click="save">{{ __('Post') }}</x-button>
        </div>
    </flux:modal>
</div>
