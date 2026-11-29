<?php

namespace App\Http\Controllers;

use App\Actions\Giveaway\DrawGiveawayAction;
use App\Exceptions\BusinessException;
use App\Http\Requests\Giveaway\DrawRequest;
use App\View\Components\Alert;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class GiveawayController extends Controller
{
    public function index(): View
    {
        // Результат последнего розыгрыша передаётся через сессию один раз и нигде не хранится
        $result = session('giveaway_result');

        return view('pages.giveaways.index', compact('result'));
    }

    public function draw(DrawRequest $request, DrawGiveawayAction $drawGiveaway): RedirectResponse
    {
        try {
            $result = $drawGiveaway->handle(
                $request->validated('post_url'),
                $request->boolean('require_repost'),
                $request->boolean('require_member'),
                (int) $request->validated('winners_count'),
            );
        } catch (BusinessException $e) {
            return back()->with(Alert::TYPE_ERROR, $e->getMessage())->withInput();
        }

        // withInput — чтобы форма осталась заполненной для повторного розыгрыша
        return redirect()->route('giveaway.index')
            ->with('giveaway_result', $result)
            ->withInput();
    }
}
