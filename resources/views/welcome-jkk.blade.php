<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>JKK Quotations | Admin Portal</title>

    {{-- Tailwind via Vite (default Laravel setup) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Extracted from JKK Logo */
        :root{
            --jkk-primary: #A7382D;      /* brand red */
            --jkk-accent:  #BE852F;      /* brand gold */
            --jkk-accent-soft: #CEA074;  /* warm gold */
            --jkk-charcoal: #3F3E3D;     /* neutral */
        }

        /* Subtle premium glow + grid texture */
        .jkk-bg::before{
            content:"";
            position: fixed;
            inset: 0;
            z-index: -2;
            background:
                radial-gradient(900px 500px at 20% 10%, rgba(167,56,45,.22), transparent 60%),
                radial-gradient(700px 450px at 85% 30%, rgba(190,133,47,.18), transparent 60%),
                radial-gradient(650px 420px at 60% 90%, rgba(206,160,116,.12), transparent 60%);
        }
        .jkk-bg::after{
            content:"";
            position: fixed;
            inset: 0;
            z-index: -1;
            opacity: .06;
            background-image:
                linear-gradient(to right, rgba(255,255,255,.08) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255,255,255,.08) 1px, transparent 1px);
            background-size: 64px 64px;
            mask-image: radial-gradient(circle at 50% 20%, rgba(0,0,0,1), rgba(0,0,0,.15) 60%, rgba(0,0,0,0) 90%);
        }

        .jkk-ring{
            box-shadow:
                0 0 0 1px rgba(255,255,255,.08) inset,
                0 30px 80px rgba(0,0,0,.55);
        }

        .jkk-accent-line{
            background: linear-gradient(90deg, transparent, var(--jkk-accent), transparent);
        }
    </style>
</head>

<body class="jkk-bg min-h-screen bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950 text-slate-100">
    {{-- Top navigation --}}
    <header class="border-b border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/jkk-logo.png') }}" alt="JKK Logo" class="h-10 w-auto rounded-md bg-white/5 border border-white/10 p-1" />
                <div>
                    <div class="text-base font-semibold leading-tight">JKK INTERNATIONAL AFRICA LTD</div>
                    <div class="text-xs text-slate-300">Quotation Management System</div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="/admin/login"
                   class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold border border-white/10 bg-white/5 hover:bg-white/10 transition">
                    Admin Login
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
        <div class="h-[2px] jkk-accent-line"></div>
    </header>

    {{-- Hero --}}
    <main>
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid items-center gap-10 lg:grid-cols-2">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs text-slate-200">
                        <span class="h-2 w-2 rounded-full" style="background: var(--jkk-accent)"></span>
                        Secure internal portal • Admin only
                    </div>

                    <h1 class="mt-5 text-3xl font-semibold tracking-tight sm:text-4xl">
                        Create professional quotations in minutes
                    </h1>

                    <p class="mt-4 text-slate-300 leading-relaxed">
                        Manage clients, generate quotation numbers automatically, calculate VAT, export polished PDFs,
                        and send quotations by email — all from one modern admin dashboard.
                    </p>

                    <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                        <a href="/admin/login"
                           class="inline-flex justify-center items-center rounded-xl px-5 py-3 text-sm font-semibold text-slate-950 transition"
                           style="background: linear-gradient(180deg, var(--jkk-accent), var(--jkk-accent-soft)); box-shadow: 0 14px 40px rgba(190,133,47,.18);">
                            Go to Admin Login
                        </a>

                        <a href="#features"
                           class="inline-flex justify-center items-center rounded-xl px-5 py-3 text-sm font-semibold bg-white/5 hover:bg-white/10 border border-white/10 transition">
                            View Features
                        </a>
                    </div>

                    <div class="mt-7 grid grid-cols-2 gap-4 text-sm text-slate-300">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10 transition">
                            <div class="font-semibold text-white">PDF Output</div>
                            <div class="mt-1">Professional layout aligned to your form.</div>
                            <div class="mt-3 h-1 w-14 rounded-full" style="background: var(--jkk-accent)"></div>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4 hover:bg-white/10 transition">
                            <div class="font-semibold text-white">Audit & Control</div>
                            <div class="mt-1">Approve & lock quotations before sending.</div>
                            <div class="mt-3 h-1 w-14 rounded-full" style="background: var(--jkk-primary)"></div>
                        </div>
                    </div>
                </div>

                {{-- Right card --}}
                <div class="rounded-3xl border border-white/10 bg-white/5 p-6 jkk-ring">
                    <div class="flex items-center justify-between">
                        <div class="text-sm font-semibold">System Overview</div>
                        <div class="text-xs text-slate-300">High-standard admin panel</div>
                    </div>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl bg-slate-950/50 border border-white/10 p-4">
                            <div class="text-xs text-slate-300">Workflow</div>
                            <div class="mt-1 font-semibold">Draft → Approved → Sent</div>
                            <div class="mt-3 h-1 w-10 rounded-full" style="background: var(--jkk-primary)"></div>
                        </div>
                        <div class="rounded-2xl bg-slate-950/50 border border-white/10 p-4">
                            <div class="text-xs text-slate-300">Currencies</div>
                            <div class="mt-1 font-semibold">USD • RWF • EUR</div>
                            <div class="mt-3 h-1 w-10 rounded-full" style="background: var(--jkk-accent)"></div>
                        </div>
                        <div class="rounded-2xl bg-slate-950/50 border border-white/10 p-4">
                            <div class="text-xs text-slate-300">Numbering</div>
                            <div class="mt-1 font-semibold">Configurable prefixes</div>
                            <div class="mt-3 h-1 w-10 rounded-full" style="background: var(--jkk-primary)"></div>
                        </div>
                        <div class="rounded-2xl bg-slate-950/50 border border-white/10 p-4">
                            <div class="text-xs text-slate-300">VAT</div>
                            <div class="mt-1 font-semibold">Toggle + rate</div>
                            <div class="mt-3 h-1 w-10 rounded-full" style="background: var(--jkk-accent)"></div>
                        </div>
                    </div>

                    <div class="mt-6 rounded-2xl border border-white/10 bg-white/5 p-4">
                        <div class="text-sm font-semibold">Quick Start</div>
                        <ol class="mt-2 space-y-1 text-sm text-slate-300 list-decimal list-inside">
                            <li>Login to Admin</li>
                            <li>Create Client</li>
                            <li>Create Quotation + Items</li>
                            <li>Approve → Download PDF / Send Email</li>
                        </ol>
                    </div>

                    <div class="mt-6 rounded-2xl border border-white/10 bg-slate-950/40 p-4">
                        <div class="text-sm font-semibold">Security</div>
                        <div class="mt-1 text-sm text-slate-300">
                            Internal access only. Role-based permissions can be enabled for Admin / Sales / Approver.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Features --}}
        <section id="features" class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-semibold">Key features</h2>
                    <p class="mt-2 text-slate-300">Designed for speed, consistency, and professional output.</p>
                </div>
            </div>

            <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @php
                    $cards = [
                        ['title'=>'Client Management','desc'=>'Centralized client contacts, ATTN, notes, and history.'],
                        ['title'=>'Automated Numbering','desc'=>'Prefix/year sequencing for consistent numbering.'],
                        ['title'=>'Professional PDFs','desc'=>'Clean layout including VAT, totals, amount in words.'],
                        ['title'=>'Email Sending','desc'=>'Send quotation PDFs directly to clients.'],
                        ['title'=>'Approval & Lock','desc'=>'Approve before sending to prevent hidden edits.'],
                        ['title'=>'Dashboard Insights','desc'=>'KPIs, charts, recent quotations with quick actions.'],
                    ];
                @endphp

                @foreach($cards as $c)
                    <div class="group rounded-3xl border border-white/10 bg-white/5 p-6 hover:bg-white/10 transition">
                        <div class="flex items-center justify-between gap-3">
                            <div class="text-lg font-semibold">{{ $c['title'] }}</div>
                            <div class="h-2 w-2 rounded-full opacity-80 group-hover:opacity-100 transition"
                                 style="background: var(--jkk-accent)"></div>
                        </div>

                        <div class="mt-2 text-sm text-slate-300 leading-relaxed">{{ $c['desc'] }}</div>

                        <div class="mt-4 h-1 w-16 rounded-full"
                             style="background: linear-gradient(90deg, var(--jkk-primary), var(--jkk-accent));"></div>
                    </div>
                @endforeach
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div class="text-sm text-slate-400">
                © {{ date('Y') }} JKK INTERNATIONAL AFRICA LTD. All rights reserved.
            </div>
            <div class="text-sm text-slate-400">
                Admin Portal: <a class="text-slate-200 hover:underline" href="/admin/login">/admin/login</a>
            </div>
        </div>
    </footer>
</body>
</html>
