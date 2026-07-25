import { Head } from "@inertiajs/react";
import { useEffect } from "react";

export default function PrintStickers({ books, donorName }: { books: any[], donorName?: string }) {
    // Generate an array of physical copies from the books array
    const copies = books.flatMap(book => 
        book.copies.map((copy: any) => ({
            accession_number: copy.accession_number,
            title: book.title,
            donorName: donorName || (copy.source === 'Donated' ? 'Anonymous Donor' : '')
        }))
    );

    // Chunk copies into pages of 44 (4 cols x 11 rows) to ensure proper page margins on every printed page
    const ITEMS_PER_PAGE = 44;
    const chunkedCopies = [];
    for (let i = 0; i < copies.length; i += ITEMS_PER_PAGE) {
        chunkedCopies.push(copies.slice(i, i + ITEMS_PER_PAGE));
    }

    useEffect(() => {
        // Automatically open print dialog on load
        setTimeout(() => {
            window.print();
        }, 500);
    }, []);

    return (
        <div className="bg-gray-100 min-h-screen pb-10 print:bg-white print:pb-0">
            <Head title="Print Book Stickers" />
            
            <style dangerouslySetInnerHTML={{ __html: `
                @page {
                    size: A4;
                    margin: 0;
                }
                @media print {
                    body {
                        margin: 0;
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }
                    .no-print {
                        display: none !important;
                    }
                    .print-container {
                        padding: 0 !important;
                        margin: 0 !important;
                        box-shadow: none !important;
                    }
                }
            `}} />

            <div className="no-print p-4 bg-white flex justify-between items-center border-b sticky top-0 z-10 shadow-sm mb-6">
                <p className="text-sm font-medium text-slate-600">
                    Previewing {copies.length} stickers across {chunkedCopies.length} page(s). The print dialog should open automatically.
                </p>
                <button 
                    onClick={() => window.print()}
                    className="px-4 py-2 bg-pink-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-pink-700"
                >
                    Print Again
                </button>
            </div>

            <div className="flex flex-col gap-6 print:gap-0">
                {chunkedCopies.map((chunk, pageIdx) => (
                    <div key={pageIdx} className="mx-auto w-[210mm] h-[297mm] bg-white print:w-[210mm] print:h-[297mm] print-container shadow-md print:shadow-none relative overflow-hidden" style={{ pageBreakAfter: 'always' }}>
                        {/* Standard 44-up A4 labels (4x11), top margin ~8.5mm, side margins ~5mm */}
                        <div className="grid grid-cols-4 content-start gap-x-[1mm] gap-y-[0mm] pt-[8.5mm] pb-[8.5mm] px-[5mm] print:pt-[8.5mm] print:pb-[8.5mm] print:px-[5mm] h-full">
                            {chunk.map((copy, idx) => (
                                <div 
                                    key={idx} 
                                    className="flex flex-col items-center justify-center h-[25.4mm] w-[48.5mm] p-1 border border-dashed border-gray-300 print:border-dashed print:border-black print:border-[0.5px] text-center"
                                >
                                    <span className="font-black text-xs uppercase text-slate-900 tracking-wider">
                                        {copy.accession_number}
                                    </span>
                                    {copy.donorName && (
                                        <span className="text-[7px] text-slate-600 print:text-black font-bold uppercase truncate w-full mt-0.5 max-w-[45mm]">
                                            {copy.donorName}
                                        </span>
                                    )}
                                </div>
                            ))}
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}
