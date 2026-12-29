<?php

namespace App\Http\Controllers;

use App\View\Presenters\SiteNavbarPresenter;
use App\View\Presenters\SpmbPagePresenter;
use Illuminate\Contracts\View\View;

final class PublicSpmbController extends Controller
{
    public function __invoke(
        SpmbPagePresenter $presenter,
        SiteNavbarPresenter $navbar,
    ): View {
        return view('spmb.index', array_merge($presenter->present(), [
            'navigation' => $navbar->present(['siteNavMode' => 'public']),
        ]));
    }
}
