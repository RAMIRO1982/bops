<?php

use App\Models\BuyerPublication;
use function Livewire\Volt\{state, on, rules, mount};

state(['publication', 'showModal' => false, 'content' => '']);
state(['show_publication'])->url();

rules(['content' => 'required|min:6|max:255']);

on([
    'show-publication-modal' => '$refresh',
    'show-publication-modal' => function ($id) {
        $this->publication = BuyerPublication::with([
                'user' => ['company', 'department', 'position']
            ])
            ->find($id);

        if($this->publication) {
            $this->showModal = true;
        }
    }
]);

mount(function () {
    if($this->show_publication) {
        $this->dispatch('show-publication-modal', $this->show_publication);
    }
});

$save = function () {
    $this->validate();

    $this->publication->responses()->create([
        'content' => $this->content,
        'user_id' => auth()->id(),
    ]);

    $this->content = '';
    $this->showModal = false;
    $this->dispatch('post-buyer-publication-response');

    Flux::toast(
        variant: 'success',
        heading: __('Comment Posted'),
        text: __('Your comment has been posted successfully!')
    );
};

?>

<div>
    <flux:modal wire:model.self="showModal" class="space-y-6">
        @if($publication)
            <div class="flex flex-row items-center justify-start mt-1">
                <img src="{{ $publication->user->profile_photo_url }}"
                     alt="{{ $publication->user->full_name }}" class="hidden md:block rounded-full mr-2 size-8">
                <div>
                    <flux:heading class="!mb-1">{{ $publication->user->full_name }}</flux:heading>
                    <flux:subheading class="text-xs">
                        <span>{{ $publication->user->company->name }}</span>
                        @if(isset($publication->user->department))
                            <span class="hidden md:inline-block">&nbsp;|&nbsp;&nbsp;{{ $publication->user->department->name }}</span>
                        @endif
                        @if(isset($publication->user->position))
                            <span class="inline-block">&nbsp;|&nbsp;&nbsp;{{ $publication->user->position->name }}</span>
                        @endif
                        <span class="inline-block">&nbsp;|&nbsp;&nbsp;{{ $publication->created_at->diffForHumans() }}</span>
                    </flux:subheading>
                </div>
            </div>
            <flux:heading class="!font-light">{{ $publication->content }}</flux:heading>

            @foreach($publication->responses as $response)
                <div class="flex flex-row items-start justify-start cursor-pointer"
                     x-on:click="$dispatch('show-publication-modal', {id: {{ $response->id }}})">
                    <img src="{{ $response->user->profile_photo_url }}"
                         alt="{{ $response->user->full_name }}" class="hidden md:block rounded-full mr-2 size-8">
                    <div class="flex flex-col justify-start items-end">
                        <div class="bg-gray-100 rounded-lg py-2 px-3">
                            <flux:heading class="!mb-1">{{ $response->user->full_name }}</flux:heading>
                            <flux:subheading class="text-xs">
                                <span>{{ $response->user->company->name }}</span>
                                @if(isset($response->user->department))
                                    <span class="hidden md:inline-block">&nbsp;|&nbsp;&nbsp;{{ $response->user->department->name }}</span>
                                @endif
                                @if(isset($response->user->position))
                                    <span class="inline-block">&nbsp;|&nbsp;&nbsp;{{ $response->user->position->name }}</span>
                                @endif
                                <span class="inline-block">&nbsp;|&nbsp;&nbsp;{{ $response->created_at->diffForHumans() }}</span>
                            </flux:subheading>
                            <flux:heading class="!font-light">{{ $response->content }}</flux:heading>
                        </div>
                        @if($response->responses->count())
                            <div class="flex flex-row items-end justify-end h-full">
                                <flux:button size="xs" icon-trailing="chat-bubble-left" variant="ghost" icon-variant="outline"
                                             x-on:click="$dispatch('show-publication-modal', {id: {{ $response->id }}})"
                                             class="!text-zinc-500"
                                >{{ $response->responses->count() }}</flux:button>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="flex flex-row items-center justify-start">
                <flux:textarea wire:model="content" placeholder="{{ __('Enter comment') }}.." rows="auto" />
                <flux:button variant="ghost" icon="paper-airplane" wire:click="save"></flux:button>
            </div>
            <flux:error name="content" />
        @endif
    </flux:modal>

</div>
