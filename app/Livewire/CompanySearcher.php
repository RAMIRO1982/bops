<?php

namespace App\Livewire;

use Livewire\Component;

class CompanySearcher extends Component
{
    public $inputSearch;
    public $suggestions = [];

    public function clearSuggestions(): void
    {
        $this->suggestions = [];
    }

    public function setSuggestion($id = null, $name = '', $type = ''): void
    {
        $this->inputSearch = $name;
        $this->suggestions = [];
        $companyId = null;
        $keywordId = null;
        $segmentId = null;

        if ($type == 'Company') {
            $companyId = $id;
        }
        if ($type == 'Keyword') {
            $keywordId = $id;
        }
        if ($type == 'Segment') {
            $segmentId = $id;
        }

        $this->dispatch('select-company', $companyId)->to(CompanyTable::class);
        $this->dispatch('select-keyword', $keywordId)->to(CompanyTable::class);
        $this->dispatch('select-segment', $segmentId)->to(CompanyTable::class);
    }

    public function search()
    {
        if ($this->inputSearch == '') {
            $this->setSuggestion();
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
