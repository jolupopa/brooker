import { Link, usePage } from '@inertiajs/react';

export default function ShipmentsIndex() {
  const { shipments } = usePage().props;

  return (
    <div className="p-6">
      <div className="flex justify-between items-center mb-4">
        <h1 className="text-xl font-semibold">Mis Solicitudes de Carga</h1>
        <Link
          href={route('shipments.create')}
          className="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700"
        >
          Nueva Solicitud
        </Link>
      </div>

      <table className="min-w-full bg-white rounded-lg shadow">
        <thead>
          <tr>
            <th className="px-4 py-2 text-left">Origen</th>
            <th className="px-4 py-2 text-left">Destino</th>
            <th className="px-4 py-2">Fecha</th>
            <th className="px-4 py-2">Estado</th>
            <th className="px-4 py-2"></th>
          </tr>
        </thead>
        <tbody>
          {shipments.map((s) => (
            <tr key={s.id}>
              <td className="px-4 py-2">{s.origin}</td>
              <td className="px-4 py-2">{s.destination}</td>
              <td className="px-4 py-2">{s.date_pickup}</td>
              <td className="px-4 py-2">{s.status}</td>
              <td className="px-4 py-2">
                <Link href={route('shipments.show', s.id)} className="text-blue-600 hover:underline">
                  Ver detalles
                </Link>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}
