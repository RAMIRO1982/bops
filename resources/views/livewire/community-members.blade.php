<?php

use App\Models\Community;
use App\Models\User;
use function Livewire\Volt\{state, computed, on, mount, protect};

state(['showModal' => false, 'members' => [], 'communityName' => '', 'community' => null, 'communityCount' => 0]);

mount(function () {
    $this->setCommunity(auth()->user()->community_id);
});

$showCommunityMembers = function () {
    $this->members = User::when($this->community, function ($query) {
        $query->where('community_id', $this->community->id);
    })->get();

    $this->showModal = true;
};

on(['show-community-requests' => function ($id) {
    $this->setCommunity($id);
}]);

on(['clear-communities' => function () {
    $this->setCommunity(null);
}]);

$setCommunity = protect(function ($communityId) {
    $this->community = Community::find($communityId);

    $this->communityCount = User::when($this->community, function ($query) {
        $query->where('community_id', $this->community->id);
    })->count();

    $this->communityName = $this->community ? $this->community->name : __('The entire BOPS community');
});

?>

<div>
    <div class="flex flex-row items-center justify-center space-x-2">
        <flux:heading class="!text-lg md:!text-xl">
            {{ __('Community') . ': ' . $this->communityName }}
        </flux:heading>
        <flux:button icon="user-circle" size="sm" variant="filled" wire:click="showCommunityMembers">{{ $this->communityCount }} {{ __('Members') }}</flux:button>
    </div>

    <flux:modal wire:model.self="showModal" variant="flyout" class="space-y-6">
        <div class="mt-2">
            <flux:heading size="lg">{{ __('Community') . ': ' . $this->communityName }}</flux:heading>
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
