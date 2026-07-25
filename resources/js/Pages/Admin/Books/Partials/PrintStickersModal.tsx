import { useState } from "react";
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
    DialogFooter,
    DialogDescription,
} from "@/Components/ui/dialog";
import { Button } from "@/Components/ui/button";
import { Input } from "@/Components/ui/input";
import { Label } from "@/Components/ui/label";
import { Icon } from "@iconify/react";

export default function PrintStickersModal({
    isOpen,
    setIsOpen,
    selectedBookIds,
    onSuccess,
}: {
    isOpen: boolean;
    setIsOpen: (val: boolean) => void;
    selectedBookIds: number[];
    onSuccess?: () => void;
}) {
    const [donorName, setDonorName] = useState("");

    const handlePrint = () => {
        if (selectedBookIds.length === 0) return;

        const url = route("books.print-stickers", {
            ids: selectedBookIds.join(","),
            donor: donorName,
        });

        window.open(url, "_blank");
        setIsOpen(false);
        setDonorName("");
        if (onSuccess) onSuccess();
    };

    return (
        <Dialog open={isOpen} onOpenChange={setIsOpen}>
            <DialogContent className="sm:max-w-md bg-white rounded-2xl border-pink-100 shadow-xl shadow-stone-200/50">
                <DialogHeader>
                    <DialogTitle className="text-xl font-black text-slate-800 flex items-center gap-2">
                        <Icon
                            icon="solar:printer-bold-duotone"
                            className="text-pink-500 w-6 h-6"
                        />
                        Print Stickers
                    </DialogTitle>
                    <DialogDescription className="text-stone-500 font-medium pt-2">
                        You have selected {selectedBookIds.length} book(s). A
                        sticker will be generated for every physical copy of the
                        selected books.
                    </DialogDescription>
                </DialogHeader>

                <div className="space-y-4 py-4">
                    <div className="space-y-1.5">
                        <Label
                            htmlFor="donor"
                            className="text-xs font-bold uppercase text-slate-600"
                        >
                            Global Donor Name (Optional)
                        </Label>
                        <Input
                            id="donor"
                            placeholder="e.g. John Doe"
                            value={donorName}
                            onChange={(e) => setDonorName(e.target.value)}
                            className="h-10 rounded-xl"
                        />
                        <p className="text-[10px] text-slate-500">
                            This name will be printed on all stickers generated in
                            this batch.
                        </p>
                    </div>
                </div>

                <DialogFooter>
                    <Button
                        type="button"
                        variant="outline"
                        onClick={() => setIsOpen(false)}
                        className="rounded-xl"
                    >
                        Cancel
                    </Button>
                    <Button
                        onClick={handlePrint}
                        className="bg-pink-500 hover:bg-pink-600 text-white rounded-xl"
                    >
                        <Icon icon="solar:printer-bold" className="mr-2" />
                        Generate & Print
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    );
}
