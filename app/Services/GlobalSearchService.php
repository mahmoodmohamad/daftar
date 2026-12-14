<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Expense;
use App\Models\HouseholdRequest;
use App\Models\JobApplication;
use App\Models\Note;
use App\Models\Reminder;
use App\Models\Subscription;
use App\Models\User;
use App\Models\VideoIdea;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class GlobalSearchService
{
    /**
     * One search box for the whole notebook.
     *
     * @return array<int, array{label: string, items: array<int, array{title: string, subtitle: string, url: string}>}>
     */
    public function search(User $user, string $term, int $limit = 6): array
    {
        $term = trim($term);

        if (Str::length($term) < 2) {
            return [];
        }

        $sections = [
            ['label' => 'مصروفات', 'items' => $this->expenses($user, $term, $limit)],
            ['label' => 'ملاحظات', 'items' => $this->notes($user, $term, $limit)],
            ['label' => 'تذكيرات', 'items' => $this->reminders($user, $term, $limit)],
            ['label' => 'كتب', 'items' => $this->books($user, $term, $limit)],
            ['label' => 'أفكار فيديوهات', 'items' => $this->ideas($user, $term, $limit)],
            ['label' => 'تقديمات وظائف', 'items' => $this->applications($user, $term, $limit)],
            ['label' => 'اشتراكات', 'items' => $this->subscriptions($user, $term, $limit)],
            ['label' => 'طلبات البيت', 'items' => $this->household($user, $term, $limit)],
        ];

        return array_values(array_filter($sections, fn (array $section) => $section['items'] !== []));
    }

    /** @return array<int, array{title: string, subtitle: string, url: string}> */
    private function expenses(User $user, string $term, int $limit): array
    {
        return Expense::ownedBy($user)
            ->where(fn (Builder $q) => $q->where('title', 'like', "%{$term}%")->orWhere('notes', 'like', "%{$term}%"))
            ->latestFirst()
            ->limit($limit)
            ->get()
            ->map(fn (Expense $expense) => [
                'title' => $expense->title,
                'subtitle' => number_format((float) $expense->amount, 2).' '.$expense->currency.' — '.$expense->spent_at->translatedFormat('j M Y'),
                'url' => route('expenses.edit', $expense),
            ])->all();
    }

    private function notes(User $user, string $term, int $limit): array
    {
        return Note::ownedBy($user)
            ->where(fn (Builder $q) => $q->where('title', 'like', "%{$term}%")->orWhere('body', 'like', "%{$term}%"))
            ->pinnedFirst()
            ->limit($limit)
            ->get()
            ->map(fn (Note $note) => [
                'title' => $note->title,
                'subtitle' => Str::limit((string) $note->body, 90),
                'url' => route('notes.edit', $note),
            ])->all();
    }

    private function reminders(User $user, string $term, int $limit): array
    {
        return Reminder::ownedBy($user)
            ->where(fn (Builder $q) => $q->where('title', 'like', "%{$term}%")->orWhere('notes', 'like', "%{$term}%"))
            ->orderBy('remind_at')
            ->limit($limit)
            ->get()
            ->map(fn (Reminder $reminder) => [
                'title' => $reminder->title,
                'subtitle' => $reminder->remind_at->translatedFormat('j M Y - g:i A'),
                'url' => route('reminders.edit', $reminder),
            ])->all();
    }

    private function books(User $user, string $term, int $limit): array
    {
        return Book::ownedBy($user)
            ->where(fn (Builder $q) => $q->where('title', 'like', "%{$term}%")->orWhere('author', 'like', "%{$term}%"))
            ->limit($limit)
            ->get()
            ->map(fn (Book $book) => [
                'title' => $book->title,
                'subtitle' => ($book->author ?: 'بدون مؤلف').' — '.(Book::STATUSES[$book->status] ?? $book->status),
                'url' => route('books.edit', $book),
            ])->all();
    }

    private function ideas(User $user, string $term, int $limit): array
    {
        return VideoIdea::ownedBy($user)
            ->where(fn (Builder $q) => $q->where('title', 'like', "%{$term}%")->orWhere('hook', 'like', "%{$term}%"))
            ->limit($limit)
            ->get()
            ->map(fn (VideoIdea $idea) => [
                'title' => $idea->title,
                'subtitle' => $idea->channel.' — '.(VideoIdea::STATUSES[$idea->status] ?? $idea->status),
                'url' => route('ideas.edit', $idea),
            ])->all();
    }

    private function applications(User $user, string $term, int $limit): array
    {
        return JobApplication::ownedBy($user)
            ->where(fn (Builder $q) => $q->where('company', 'like', "%{$term}%")->orWhere('role', 'like', "%{$term}%"))
            ->limit($limit)
            ->get()
            ->map(fn (JobApplication $application) => [
                'title' => $application->company.' — '.$application->role,
                'subtitle' => JobApplication::STATUSES[$application->status] ?? $application->status,
                'url' => route('applications.edit', $application),
            ])->all();
    }

    private function subscriptions(User $user, string $term, int $limit): array
    {
        return Subscription::ownedBy($user)
            ->where('name', 'like', "%{$term}%")
            ->limit($limit)
            ->get()
            ->map(fn (Subscription $subscription) => [
                'title' => $subscription->name,
                'subtitle' => number_format((float) $subscription->amount, 2).' '.$subscription->currency.' — '.(Subscription::CYCLES[$subscription->cycle] ?? $subscription->cycle),
                'url' => route('subscriptions.edit', $subscription),
            ])->all();
    }

    private function household(User $user, string $term, int $limit): array
    {
        return HouseholdRequest::ownedBy($user)
            ->where(fn (Builder $q) => $q->where('title', 'like', "%{$term}%")->orWhere('notes', 'like', "%{$term}%"))
            ->limit($limit)
            ->get()
            ->map(fn (HouseholdRequest $item) => [
                'title' => $item->title,
                'subtitle' => HouseholdRequest::STATUSES[$item->status] ?? $item->status,
                'url' => route('household.edit', $item),
            ])->all();
    }
}
