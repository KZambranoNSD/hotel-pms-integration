<?php

namespace App\Http\Middleware;

use App\Models\Hotel;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ResolveTenant
{
    /**
     * Resolve the current tenant (hotel) from the {hotel} route parameter.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $hotelUuid = $request->route('hotel');

        if (! $hotelUuid) {
            throw new NotFoundHttpException('Hotel not found.');
        }

        // Set the current hotel
        $hotel = Hotel::where('uuid', $hotelUuid)->firstOrFail();
        $hotel->makeCurrent();

        // To not conflict with the route parameter in the controller
        $request->route()->forgetParameter('hotel');

        return $next($request);
    }
}
