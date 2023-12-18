<?php

namespace App\Livewire;

use Livewire\Component;

class CompanySearcher extends Component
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

        if ($type == 'Company') {
            $this->dispatch('select-company', $id)->to(CompanyTable::class);
        } elseif ($type == 'Keyword') {
            $this->dispatch('select-keyword', $id)->to(CompanyTable::class);
        } elseif ($type == 'Segment') {
            $this->dispatch('select-segment', $id)->to(CompanyTable::class);
        }
    }

    public function search()
    {
        if ($this->inputSearch == '') {
            $this->clearSuggestions();
            return;
        }

        $companies = \DB::table('companies')->select('id', 'name')
            ->addSelect(\DB::raw("'Company' as type"))->where('name', 'like', "%{$this->inputSearch}%");

        $keywords = \DB::table('keywords')->select('id', 'name')
            ->addSelect(\DB::raw("'Keyword' as type"))->where('name', 'like', "%{$this->inputSearch}%");

        $this->suggestions = \DB::table('segments')->select('id', 'name')
            ->addSelect(\DB::raw("'Segment' as type"))->where('name', 'like', "%{$this->inputSearch}%")
            ->union($keywords)
            ->union($companies)
            ->limit(50)
            ->get();
    }

    public function render()
    {
        return view('livewire.company-searcher');
    }
}
