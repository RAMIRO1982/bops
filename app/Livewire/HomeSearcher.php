<?php

namespace App\Livewire;

use Illuminate\Support\Str;
use Livewire\Component;

class HomeSearcher extends Component
{
    public $inputSearch;

    public $suggestions = [];

    public function clearSuggestions(): void
    {
        $this->inputSearch = '';
        $this->suggestions = [];
    }

    public function setSuggestion($id = null, $type = ''): void
    {
        $this->clearSuggestions();
        $this->dispatch('add-filter', $id, Str::plural(strtolower($type)), $type);
    }

    public function search(): void
    {
        if ($this->inputSearch == '') {
            $this->clearSuggestions();

            return;
        }

        $companies = \DB::table('companies')->select('id', 'name')
            ->where('confirmed', 1)
            ->addSelect(\DB::raw("'Company' as type"))->where('name', 'like',
                "%{$this->inputSearch}%");

        $this->suggestions = \DB::table('keywords')->select('id', 'name')
            ->addSelect(\DB::raw("'Keyword' as type"))->where('name', 'like', "%{$this->inputSearch}%")
            ->union($companies)
            ->orderBy('name')
            ->limit(50)
            ->get();
    }

    public function render()
    {
        return view('livewire.home-searcher');
    }
}
