import React from "react";
import { Link, router, usePage } from "@inertiajs/react";

export default function Layout({ children }: { children: React.ReactNode }) {
  const { sidebar, auth, flash } = usePage<any>().props;

  function logout() {
    router.post("/logout");
  }

  return (
    <div className="min-h-screen bg-slate-100 text-slate-800">
      <header className="bg-indigo-800 px-8 py-4 text-white flex justify-between">
        <b>SiPustaka</b>
        <span>
          {auth?.user?.name} | {auth?.user?.role}
          <button
            type="button"
            className="ml-5 underline"
            onClick={logout}
          >
            Keluar
          </button>
        </span>
      </header>
      <div className="flex">
        <aside className="w-56 min-h-screen bg-white p-5 space-y-3">
          {sidebar?.map((item: any) => (
            <div key={item.href}>
              <Link href={item.href} className="text-indigo-700">
                {item.label}
              </Link>
            </div>
          ))}
        </aside>
        <main className="p-8 flex-1">
          {flash?.success && (
            <p className="mb-4 rounded bg-green-100 p-3 text-green-800">
              {flash.success}
            </p>
          )}
          {children}
        </main>
      </div>
    </div>
  );
}
