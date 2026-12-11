<?php

namespace App\Http\Controllers;

use App\View\Presenters\PpdbPagePresenter;
use App\View\Presenters\SiteNavbarPresenter;
use Illuminate\Contracts\View\View;

final class PublicPpdbController extends Controller
{
    public function __invoke(
        PpdbPagePresenter $presenter,
        SiteNavbarPresenter $navbar,
    ): View {
        return view('ppdb.index', array_merge($presenter->present(), [
            'navigation' => $navbar->present(['siteNavMode' => 'public']),
        ]));
    }
}
