import React, { useEffect, useState } from "react";
import Layout from "../../../../../../resources/js/Layouts/AppLayout";

type Loan = {
  id: number;
  nama_peminjam: string;
  judul_buku: string;
  tanggal_pinjam: string;
  tanggal_kembali: string | null;
  status: "Dipinjam" | "Dikembalikan";
  bukti_url: string | null;
};

type LoanForm = Omit<Loan, "id" | "bukti_url"> & {
  bukti: File | null;
};

const emptyForm: LoanForm = {
  nama_peminjam: "",
  judul_buku: "",
  tanggal_pinjam: "",
  tanggal_kembali: "",
  status: "Dipinjam",
  bukti: null,
};

export default function Loans() {
  const [rows, setRows] = useState<Loan[]>([]);
  const [errors, setErrors] = useState<Record<string, string[]>>({});
  const [editing, setEditing] = useState<number | null>(null);
  const [form, setForm] = useState<LoanForm>(emptyForm);
  const [success, setSuccess] = useState("");
  const [requestError, setRequestError] = useState("");

  function csrfHeaders(): Record<string, string> {
    const metaToken = document.querySelector<HTMLMetaElement>(
      'meta[name="csrf-token"]',
    )?.content;
    const xsrfCookie = document.cookie
      .split("; ")
      .find((cookie) => cookie.startsWith("XSRF-TOKEN="))
      ?.split("=")[1];

    return {
      Accept: "application/json",
      ...(metaToken ? { "X-CSRF-TOKEN": metaToken } : {}),
      ...(xsrfCookie ? { "X-XSRF-TOKEN": decodeURIComponent(xsrfCookie) } : {}),
    };
  }

  async function load() {
    const response = await fetch("/api/loans", {
      credentials: "same-origin",
      headers: { Accept: "application/json" },
    });

    if (response.status === 401) {
      throw new Error("Sesi login berakhir. Silakan login kembali.");
    }
    if (response.status === 419) {
      throw new Error("Sesi telah kedaluwarsa. Muat ulang halaman.");
    }
    if (!response.ok) {
      throw new Error(`Daftar peminjaman gagal dimuat (HTTP ${response.status}).`);
    }

    const result = await response.json();
    setRows(Array.isArray(result) ? result : []);
  }

  useEffect(() => {
    load().catch((error: Error) => setRequestError(error.message));
  }, []);

  function change(event: React.ChangeEvent<HTMLInputElement | HTMLSelectElement>) {
    const target = event.target;
    setForm((current) => ({
      ...current,
      [target.name]:
        target instanceof HTMLInputElement && target.type === "file"
          ? target.files?.[0] ?? null
          : target.value,
    }));
    setErrors((current) => ({ ...current, [target.name]: [] }));
  }

  async function save(event: React.FormEvent<HTMLFormElement>) {
    event.preventDefault();
    setSuccess("");
    setRequestError("");

    const data = new FormData();
    Object.entries(form).forEach(([key, value]) => {
      if (value !== null) {
        data.append(key, value);
      }
    });

    const headers = csrfHeaders();
    let response: Response;
    try {
      response = await fetch(editing ? `/api/loans/${editing}` : "/api/loans", {
        method: "POST",
        credentials: "same-origin",
        headers,
        body: data,
      });
    } catch {
      setRequestError("Koneksi gagal saat menyimpan peminjaman.");
      return;
    }

    if (response.status === 422) {
      setErrors((await response.json()).errors);
      return;
    }

    if (!response.ok) {
      if (response.status === 401) {
        setRequestError("Sesi login berakhir. Silakan login kembali.");
      } else if (response.status === 419) {
        setRequestError("Sesi telah kedaluwarsa. Muat ulang halaman.");
      } else if (response.status === 403) {
        setRequestError("Anda tidak memiliki izin untuk menyimpan peminjaman.");
      } else {
        setRequestError(`Tidak dapat menyimpan peminjaman (HTTP ${response.status}).`);
      }
      return;
    }

    setErrors({});
    setForm(emptyForm);
    setEditing(null);
    setSuccess(editing ? "Peminjaman berhasil diperbarui." : "Peminjaman berhasil ditambahkan.");
    try {
      await load();
    } catch (error) {
      setRequestError(error instanceof Error ? error.message : "Daftar peminjaman gagal dimuat.");
    }
  }

  async function remove(id: number) {
    setSuccess("");
    setRequestError("");

    const headers = csrfHeaders();
    let response: Response;
    try {
      response = await fetch(`/api/loans/${id}`, {
        method: "DELETE",
        credentials: "same-origin",
        headers,
      });
    } catch {
      setRequestError("Koneksi gagal saat menghapus peminjaman.");
      return;
    }

    if (!response.ok) {
      setRequestError("Tidak dapat menghapus peminjaman.");
      return;
    }

    try {
      await load();
    } catch (error) {
      setRequestError(error instanceof Error ? error.message : "Daftar peminjaman gagal dimuat.");
      return;
    }
    setSuccess("Peminjaman berhasil dihapus.");
  }

  return (
    <Layout>
      <h1 className="mb-4 text-2xl font-bold">Peminjaman</h1>
      {success && <p className="mb-4 rounded bg-green-100 p-3 text-green-800">{success}</p>}
      {requestError && <p role="alert" className="mb-4 rounded bg-red-100 p-3 text-red-800">{requestError}</p>}
      <form onSubmit={save} className="mb-5 grid grid-cols-2 gap-3 bg-white p-4">
        {(["nama_peminjam", "judul_buku", "tanggal_pinjam", "tanggal_kembali"] as const).map((key) => (
          <label key={key}>
            {key}
            <input
              className="block w-full border p-2"
              type={key.startsWith("tanggal") ? "date" : "text"}
              name={key}
              value={form[key] ?? ""}
              onChange={change}
            />
            {errors[key]?.map((error) => <small key={error} className="text-red-600">{error}</small>)}
          </label>
        ))}
        <label>
          Status
          <select className="block border p-2" name="status" value={form.status} onChange={change}>
            <option>Dipinjam</option>
            <option>Dikembalikan</option>
          </select>
          {errors.status?.map((error) => <small key={error} className="text-red-600">{error}</small>)}
        </label>
        <label>
          Bukti JPG/PNG/PDF maks 2 MB
          <input
            className="block"
            type="file"
            name="bukti"
            accept=".jpg,.jpeg,.png,.pdf"
            onChange={change}
          />
          {editing && <small className="block">Kosongkan jika bukti lama tetap digunakan.</small>}
          {errors.bukti?.map((error) => <small key={error} className="text-red-600">{error}</small>)}
        </label>
        <button className="bg-indigo-700 p-2 text-white">
          {editing ? "Simpan perubahan" : "Tambah"}
        </button>
        {editing && (
          <button
            type="button"
            className="p-2 text-gray-700"
            onClick={() => {
              setEditing(null);
              setForm(emptyForm);
              setErrors({});
            }}
          >
            Batal
          </button>
        )}
      </form>
      <table className="w-full bg-white">
        <thead>
          <tr>
            {["Peminjam", "Buku", "Pinjam", "Kembali", "Status", "Bukti", "Aksi"].map((heading) => (
              <th className="p-2 text-left" key={heading}>{heading}</th>
            ))}
          </tr>
        </thead>
        <tbody>
          {rows.map((loan) => (
            <tr key={loan.id} className="border-t">
              <td className="p-2">{loan.nama_peminjam}</td>
              <td>{loan.judul_buku}</td>
              <td>{loan.tanggal_pinjam}</td>
              <td>{loan.tanggal_kembali || "-"}</td>
              <td>{loan.status}</td>
              <td>
                {loan.bukti_url && (
                  <a
                    className="text-blue-700 underline"
                    target="_blank"
                    rel="noreferrer"
                    href={loan.bukti_url}
                  >
                    Buka
                  </a>
                )}
              </td>
              <td>
                <button
                  onClick={() => {
                    setEditing(loan.id);
                    setForm({
                      nama_peminjam: loan.nama_peminjam,
                      judul_buku: loan.judul_buku,
                      tanggal_pinjam: loan.tanggal_pinjam,
                      tanggal_kembali: loan.tanggal_kembali ?? "",
                      status: loan.status,
                      bukti: null,
                    });
                    setErrors({});
                  }}
                  className="mr-2 text-blue-700"
                >
                  Edit
                </button>
                <button onClick={() => remove(loan.id)} className="text-red-700">
                  Hapus
                </button>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </Layout>
  );
}
