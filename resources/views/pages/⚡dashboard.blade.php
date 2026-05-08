<?php

use App\Models\Campaign;
use Cameronbird6\Librarian\Facades\KB;
use Cameronbird6\Librarian\Jobs\CompileKnowledgeBase;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.guest')] #[Title('Librarian Demo Dashboard')] class extends Component {
    public string $activeTab = 'sessions';

    public ?Campaign $campaign = null;

    public string $sessionText = '';

    public string $sessionSource = '';

    public string $question = '';

    public string $context = '';

    public string $answer = '';

    public string $notice = '';

    /**
     * @var array<string, mixed>
     */
    public array $status = [];

    /**
     * @var array<string, list<array{title: string, slug: string, source: string, tags: list<string>, links: list<string>, created_at: ?string, updated_at: ?string}>>
     */
    public array $wikiByTag = [];

    /**
     * @var list<string>
     */
    private array $wikiTags = ['npc', 'location', 'faction', 'quest', 'event', 'item', 'session'];

    public function mount(): void
    {
        $this->campaign = Campaign::query()->first();

        if ($this->campaign === null) {
            $this->campaign = Campaign::factory()->create([
                'name' => 'Ashfall Horizon',
                'premise' => 'A frontier campaign where rival factions race to control relics beneath an ancient caldera.',
            ]);
        }

        $this->refreshWiki();
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['sessions', 'wiki', 'ask'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function ingestSession(): void
    {
        $this->validate([
            'sessionText' => ['required', 'string', 'min:50'],
            'sessionSource' => ['nullable', 'string', 'max:100'],
        ]);

        $source = $this->sessionSource !== '' ? $this->sessionSource : 'session-'.now()->format('Ymd-His');

        $this->campaign?->kb()->ingest($this->sessionText, $source);

        if ($this->campaign !== null) {
            CompileKnowledgeBase::dispatch($this->campaign->knowledgeBaseScope());
        }

        $this->sessionText = '';
        $this->sessionSource = '';
        $this->notice = 'Session ingested. Compile job queued.';

        $this->refreshWiki();
        $this->setTab('wiki');
    }

    public function compileNow(): void
    {
        if ($this->campaign !== null) {
            CompileKnowledgeBase::dispatch($this->campaign->knowledgeBaseScope());
            $this->notice = 'Compile job queued.';
        }

        $this->refreshWiki();
    }

    public function askQuestion(): void
    {
        $this->validate([
            'question' => ['required', 'string', 'min:5'],
        ]);

        if ($this->campaign === null) {
            $this->context = '';
            $this->answer = 'No campaign available.';

            return;
        }

        $this->context = KB::scopedTo($this->campaign->knowledgeBaseScope())
            ->forContext($this->question)
            ->withRelated()
            ->toString();
        $this->answer = $this->buildAnswerPanel($this->context);
    }

    public function refreshWiki(): void
    {
        if ($this->campaign === null) {
            $this->status = [];
            $this->wikiByTag = [];

            return;
        }

        $kb = $this->campaign->kb();

        $this->status = $kb->status();

        $grouped = [];
        foreach ($this->wikiTags as $tag) {
            $notes = $kb->byTag($tag);

            if ($notes !== []) {
                $grouped[$tag] = array_map(function (object $note): array {
                    return [
                        'title' => (string) ($note->title ?? ''),
                        'slug' => (string) ($note->slug ?? ''),
                        'source' => (string) ($note->source ?? ''),
                        'tags' => array_values($note->tags ?? []),
                        'links' => array_values($note->links ?? []),
                        'created_at' => $note->createdAt instanceof \DateTimeInterface ? $note->createdAt->format(DATE_ATOM) : null,
                        'updated_at' => $note->updatedAt instanceof \DateTimeInterface ? $note->updatedAt->format(DATE_ATOM) : null,
                    ];
                }, $notes);
            }
        }

        $this->wikiByTag = $grouped;
    }

    private function buildAnswerPanel(string $context): string
    {
        if (str_contains($context, '_No matching knowledge-base entries._')) {
            return 'No compiled context yet. Ingest sessions and run compile, then ask again.';
        }

        return "Use the context panel as prompt context for your LLM call.\n\nFor this MVP, the dashboard surfaces retrieved knowledge-base context and queue status for validation.";
    }
};
?>

<div class="space-y-6">
    <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <h1 class="text-2xl font-semibold">Librarian Demo Dashboard</h1>
        <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">
            Campaign: <span class="font-medium">{{ $campaign?->name ?? 'N/A' }}</span>
        </p>
        @if ($notice !== '')
            <p class="mt-3 rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                {{ $notice }}
            </p>
        @endif
    </div>

    <div class="flex flex-wrap gap-2">
        <button type="button" wire:click="setTab('sessions')" class="rounded-lg px-4 py-2 text-sm font-medium {{ $activeTab === 'sessions' ? 'bg-zinc-900 text-white dark:bg-zinc-100 dark:text-zinc-900' : 'bg-zinc-200 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200' }}">Sessions</button>
        <button type="button" wire:click="setTab('wiki')" class="rounded-lg px-4 py-2 text-sm font-medium {{ $activeTab === 'wiki' ? 'bg-zinc-900 text-white dark:bg-zinc-100 dark:text-zinc-900' : 'bg-zinc-200 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200' }}">Wiki</button>
        <button type="button" wire:click="setTab('ask')" class="rounded-lg px-4 py-2 text-sm font-medium {{ $activeTab === 'ask' ? 'bg-zinc-900 text-white dark:bg-zinc-100 dark:text-zinc-900' : 'bg-zinc-200 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200' }}">Ask</button>
    </div>

    @if ($activeTab === 'sessions')
        <section class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <h2 class="text-lg font-semibold">Session Ingest</h2>
            <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">Paste session text, ingest into the campaign KB, then queue compile.</p>

            <form wire:submit="ingestSession" class="mt-4 space-y-4">
                <div>
                    <label for="session-source" class="mb-1 block text-sm font-medium">Source label</label>
                    <input id="session-source" type="text" wire:model="sessionSource" placeholder="session-004" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950" />
                </div>

                <div>
                    <label for="session-text" class="mb-1 block text-sm font-medium">Session text</label>
                    <textarea id="session-text" rows="14" wire:model="sessionText" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm leading-6 dark:border-zinc-700 dark:bg-zinc-950"></textarea>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Ingest + Queue Compile</button>
                    <button type="button" wire:click="compileNow" class="rounded-lg bg-zinc-800 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-700">Queue Compile Only</button>
                </div>
            </form>
        </section>
    @endif

    @if ($activeTab === 'wiki')
        <section class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-lg font-semibold">Compiled Wiki</h2>
                <button type="button" wire:click="refreshWiki" class="rounded-lg bg-zinc-200 px-3 py-1.5 text-xs font-medium text-zinc-800 dark:bg-zinc-800 dark:text-zinc-100">Refresh</button>
            </div>

            <div class="mt-4 grid gap-3 md:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-lg border border-zinc-200 p-3 text-sm dark:border-zinc-700">Notes: <span class="font-semibold">{{ $status['note_count'] ?? 0 }}</span></div>
                <div class="rounded-lg border border-zinc-200 p-3 text-sm dark:border-zinc-700">Tags: <span class="font-semibold">{{ $status['tag_count'] ?? 0 }}</span></div>
                <div class="rounded-lg border border-zinc-200 p-3 text-sm dark:border-zinc-700">Raw pending: <span class="font-semibold">{{ $status['raw_pending'] ?? 0 }}</span></div>
                <div class="rounded-lg border border-zinc-200 p-3 text-sm dark:border-zinc-700">Raw processed: <span class="font-semibold">{{ $status['raw_processed'] ?? 0 }}</span></div>
            </div>

            <div class="mt-6 space-y-5">
                @forelse ($wikiByTag as $tag => $notes)
                    <div>
                        <h3 class="text-sm font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-300">{{ $tag }}</h3>
                        <ul class="mt-2 space-y-2">
                            @foreach ($notes as $note)
                                <li wire:key="{{ $tag }}-{{ $note['slug'] }}" class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                                    <p class="text-sm font-medium">{{ $note['title'] }}</p>
                                    <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-300">{{ $note['slug'] }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @empty
                    <p class="text-sm text-zinc-600 dark:text-zinc-300">No compiled notes grouped by demo tags yet.</p>
                @endforelse
            </div>
        </section>
    @endif

    @if ($activeTab === 'ask')
        <section class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <h2 class="text-lg font-semibold">Ask</h2>
            <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">Uses <code>KB::forContext($question)->withRelated()->toString()</code> against the campaign scope.</p>

            <form wire:submit="askQuestion" class="mt-4 space-y-4">
                <input type="text" wire:model="question" placeholder="What does Lady Mirel know about Emberwatch?" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-950" />
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">Get Context</button>
            </form>

            <div class="mt-6 grid gap-4 lg:grid-cols-2">
                <div>
                    <h3 class="mb-2 text-sm font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-300">Context</h3>
                    <pre class="max-h-96 overflow-auto rounded-lg border border-zinc-200 bg-zinc-50 p-3 text-xs leading-5 dark:border-zinc-700 dark:bg-zinc-950">{{ $context !== '' ? $context : 'No context loaded yet.' }}</pre>
                </div>
                <div>
                    <h3 class="mb-2 text-sm font-semibold uppercase tracking-wide text-zinc-500 dark:text-zinc-300">Answer Panel</h3>
                    <pre class="max-h-96 overflow-auto rounded-lg border border-zinc-200 bg-zinc-50 p-3 text-xs leading-5 dark:border-zinc-700 dark:bg-zinc-950">{{ $answer !== '' ? $answer : 'Answer output appears after retrieving context.' }}</pre>
                </div>
            </div>
        </section>
    @endif
</div>
