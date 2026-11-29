// What makes this kit this kit. Every other file under resources/js is the
// same in each rsc-kit starter kit - Laravel, Go and Node - and is synced
// between them; only this one says which backend is answering.
export const kit = {
    backend: 'Laravel',
    repository: 'https://github.com/rsc-kit/laravel-starter-kit',
    docs: 'https://docs.rsc-kit.dev/hosts/laravel/starter-kit/',
    where: [
        ['resources/js/app', 'Pages, layouts and middleware.ts guards'],
        ['app/Rsc', "What pages read: rpc('Shared.user') is App\\Rsc\\Shared::user()"],
        ['app/Rsc/Actions', 'What forms submit to, most of them through Fortify'],
    ],
} as const;
