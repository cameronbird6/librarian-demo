<?php

namespace App\Models;

use Cbirddev\Librarian\Concerns\HasKnowledgeBase;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    /** @use HasFactory<\Database\Factories\CampaignFactory> */
    use HasFactory;
    use HasKnowledgeBase;

    protected string $kbPath = 'campaigns/{key}';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'premise',
    ];

    public function knowledgeBaseScope(): string
    {
        return 'campaigns/'.(string) $this->getKey();
    }
}
