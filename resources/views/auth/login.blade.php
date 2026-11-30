@extends('layouts.app')

@section('title', 'Login — MAS Al Mursyid')

@section('content')
    <section class="max-w-md mx-auto px-4 py-16">
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
            <h1 class="text-2xl font-bold text-slate-900 mb-1">Login Akun</h1>
            <p class="text-sm text-slate-500 mb-6">Masuk ke panel pengelolaan website MAS Al Mursyid.</p>

            <form action="/login" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" required
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-600"
                        placeholder="admin@almursyid.sch.id">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-600"
                        placeholder="••••••••">
                </div>

                <button type="submit"
                    class="w-full bg-emerald-800 text-white font-semibold py-2.5 rounded-lg hover:bg-emerald-900 transition">
                    Masuk
                </button>
            </form>
        </div>
    </section>
@endsection