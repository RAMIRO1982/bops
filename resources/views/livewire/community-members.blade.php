<?php

use App\Models\Community;
use App\Models\User;
use function Livewire\Volt\{state, computed, on, mount, protect};

state(['showModal' => false, 'members' => [], 'community' => null, 'communityCount' => 0, 'title' => '']);

mount(function () {
    $this->setCommunity(auth()->user()->community_id);
});

$showCommunityMembers = function () {
    $this->members = User::when($this->community, function ($query) {
            $query->where('community_id', $this->community->id);
        })
        ->whereDoesntHave('company', function ($query) {
            $query->where('name', 'BOPS');
        })
        ->get();

    $this->showModal = true;
};

on([
    'show-community-requests' => function ($id) {
        $this->setCommunity($id);
    },
    'clear-communities' => function () {
        $this->setCommunity(null);
    },
    'show-request-in-my-interest' => function () {
        $this->communityCount = 0;
        $this->title = __('Requests in your interest categories');
    },
    'show-companies-in-my-industry' => function () {
        $this->communityCount = 0;
        $this->title = __('Publications in your business sector');
    }
]);

$setCommunity = protect(function ($communityId) {
    $this->community = Community::find($communityId);

    $this->communityCount = User::when($this->community, function ($query) {
        $query->where('community_id', $this->community->id);
    })->count();

    $this->title = __('Community') . ': ';
    $this->title .= $this->community ? $this->community->name : __('The entire BOPS community');
});
?>

<div>
    <div class="flex flex-row items-center justify-center space-x-2">
        <flux:heading class="!text-lg md:!text-xl">
            {{ $this->title }}
        </flux:heading>
        @if($this->communityCount > 0)
            <flux:button icon="user-circle" size="sm" variant="filled" wire:click="showCommunityMembers" class="hidden md:flex">{{ $this->communityCount }} {{ __('Members') }}</flux:button>
        @endif
    </div>

    <flux:modal wire:model.self="showModal" variant="flyout" class="space-y-6">
        <div class="mt-2">
            <flux:heading size="lg">{{ $this->title }}</flux:heading>
            <flux:subheading>{{ count($this->members) . ' ' . __('Members') }}</flux:subheading>
        </div>
        <div class="space-y-4">
            @foreach($members as $member)
                <div class="flex items>center space-x-4">
                    <div class="flex flex-row items-center justify-start mt-1">
                        <img src="{{ $member->profile_photo_url }}"
                             alt="{{ $member->full_name }}" class="hidden md:block rounded-full mr-2 size-8">
                        <div>
                            <flux:heading class="!mb-1">{{ $member->full_name }}</flux:heading>
                            <flux:subheading class="text-xs">
                                <span>{{ $member->company->name }}</span>
                                @if(isset($member->department))
                                    <span class="hidden md:inline-block">&nbsp;|&nbsp;&nbsp;{{ $member->department->name }}</span>
                                @endif
                                @if(isset($member->position))
                                    <span class="inline-block">&nbsp;|&nbsp;&nbsp;{{ $member->position->name }}</span>
                                @endif
                            </flux:subheading>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </flux:modal>
</div>
