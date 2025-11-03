import React from 'react'

export default function ValueProposition() {
  const values = [
    {
      title: 'Simple',
      description: 'Single-piece design. No filters, no consumables, no drama. Installs in minutes.',
    },
    {
      title: 'Durable',
      description: 'Aluminum construction that resists corrosion and stands up to vac-truck operations.',
    },
    {
      title: 'Efficient',
      description: 'Intercepts floatables and coarse sediment at the outlet so lines keep flowing.',
    },
    {
      title: 'Crew-friendly',
      description: 'Mounts with a keyed screw or hanger bar. Designed for tight basins and real-world crews.',
    },
  ]

  return (
    <section className="py-20 px-6 bg-white">
      <div className="max-w-6xl mx-auto">
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          {values.map((value, index) => (
            <div key={index} className="text-center">
              <h2 className="text-2xl font-bold mb-4 text-gray-900 font-gilda">
                {value.title}
              </h2>
              <p className="text-gray-700 leading-relaxed">
                {value.description}
              </p>
            </div>
          ))}
        </div>
      </div>
    </section>
  )
}
