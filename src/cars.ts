export interface Cars {
  vin: string;
  title: string;
  description: string | null;
  salesperson_id: number;
  make: string;
  model: string;
  year: number;
  mileage: number;
  owners: number;
  papers: typeof PAPERS[number];
  listing_price: string;
  status: typeof STATUSES[number];
  city: string;
  state: string;
  body_type: typeof BODY_TYPES[number];
  image_url: string | null;
  images?: string[];
  dealership?: string;
  exterior_color: string;
  interior_color: string;
  fuel_type: typeof FUEL_TYPES[number];
  transmission: typeof TRANSMISSIONS[number];
  drivetrain: typeof DRIVETRAINS[number];
  created_at: string;
  match_score: string | null;
}

export interface SavedCar extends Cars {
  saved_date: string;
}

export interface PurchasedCar extends Cars {
  purchase_date: string;
}

export const PAPERS = ['Clean', 'Rebuilt', 'Salvage', 'Flood', 'Lemon', 'Junk', 'Other', 'Unknown'] as const;
export const STATUSES = ['Available', 'Sold', 'Unlisted'] as const;
export const BODY_TYPES = ['Sedan', 'Hatchback', 'Coupe', 'Full-Size SUV', 'Mid-Size SUV', 'Compact SUV', 'Pickup', 'Heavy-Duty Pickup', 'Commercial Truck'] as const;
export const FUEL_TYPES = ['Diesel', 'Gas', 'Hybrid', 'EV', 'Other', 'Unknown'] as const;
export const TRANSMISSIONS = ['Manual', 'Automatic', 'Other', 'Unknown'] as const;
export const DRIVETRAINS = ['FWD', 'RWD', 'AWD', '4WD', 'Other', 'Unknown'] as const;

export interface CarFilters {
  search?: string,
  minPrice?: number | '';
  maxPrice?: number | '';
  minYear?: number | '';
  maxYear?: number | '';
  make?: string;
  model?: string;
  maxMileage?: number | '';
  maxOwners?: number | '';
  bodyType?: string;
  fuelType?: string;
  transmission?: string;
  drivetrain?: string;
  papers?: string;
  state?: string;
  city?: string;
  exteriorColor?: string;
  interiorColor?: string;
  dealership?: string;
}

export type Preferences = Required<Omit<CarFilters, 'search' | 'dealership'>>;

export interface Dealership {
  dealership_id: number;
  name: string;
  location: string;
  listings: number;
  sold: number;
  salespeople: number;
}

export interface CarRelaxation {
  bodyType?: {
    requested: string;
    level: 'siblings' | 'root';
    shownTypes: string[];
  };
  drivetrain?: {
    requested: string;
    shown: string;
  };
  numeric?: ('price' | 'mileage' | 'year')[];
}

export interface CarSearchResult {
  cars: Cars[];
  relaxation: CarRelaxation | null;
}

export async function getCars(
  filters: CarFilters = {},
  signal?: AbortSignal
): Promise<CarSearchResult> {
  const params = new URLSearchParams();

  for (const [key, value] of Object.entries(filters)) {
    if (value !== undefined && value !== null && value !== '') {
      params.set(key, String(value));
    }
  }

  const query = params.toString();
  const url = query ? `/api/cars?${query}` : '/api/cars';

  const res = await fetch(url, { signal });

  if (!res.ok) {
    throw new Error(`Failed to fetch cars: ${res.status}`);
  }

  return res.json();
}

export async function getCar(vin: string): Promise<Cars | null> {
  const res = await fetch(
    `/api/cars?vin=${encodeURIComponent(vin)}`
  );

  if (!res.ok) {
    throw new Error(`Failed to fetch car: ${res.status}`);
  }

  return res.json();
}

export async function getSavedCars(): Promise<SavedCar[]> {
    const res = await fetch('/api/saved');

    if (!res.ok) {
        throw new Error(`Failed to fetch saved cars: ${res.status}`);
    }

    return res.json();
}

export async function saveCar(vin: string): Promise<void> {
    const res = await fetch('/api/saved', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ vin })
    });

    if (!res.ok) {
        throw new Error(`Failed to save car: ${res.status}`);
    }
}

export async function unsaveCar(vin: string): Promise<void> {
    const res = await fetch('/api/saved', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ vin })
    });

    if (!res.ok) {
        throw new Error(`Failed to unsave car: ${res.status}`);
    }
}

export async function getPurchasedCars(): Promise<PurchasedCar[]> {
    const res = await fetch('/api/purchases');

    if(!res.ok) {
        throw new Error(`Failed to fetch purchased cars: ${res.status}`);
    }

    return res.json();
}

export async function buyCar(vin: string): Promise<void> {
    const res = await fetch('/api/purchases', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ vin })
    });

    if(!res.ok) {
        throw new Error(`Failed to buy car: ${res.status}`);
    }
}

export async function returnCar(vin: string): Promise<void> {
    const res = await fetch('/api/purchases', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ vin })
    });

    if(!res.ok) {
        throw new Error(`Failed to return car: ${res.status}`);
    }
}

export async function getListedCars(): Promise<Cars[]> {
    const res = await fetch('/api/listed');

    if(!res.ok) {
        throw new Error(`Failed to fetch listed cars: ${res.status}`);
    }

    return res.json();
}

export async function createListing(listing: FormData): Promise<void> {
    const res = await fetch('/api/listed', {
        method: 'POST',
        body: listing
    });

    if(!res.ok) {
        throw new Error(`Failed to create listing: ${res.status}`);
    }
}

export async function setListingPublished(vin: string, published: boolean): Promise<void> {
    const res = await fetch('/api/listed', {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ vin, published })
    });

    if(!res.ok) {
        throw new Error(`Failed to update listing: ${res.status}`);
    }
}

export async function takeDownListing(vin: string): Promise<void> {
    const res = await fetch('/api/listed', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ vin })
    });

    if(!res.ok) {
        throw new Error(`Failed to take down listing: ${res.status}`);
    }
}

export async function getDealerships(): Promise<Dealership[]> {
    const res = await fetch('/api/dealerships');

    if(!res.ok) {
        throw new Error(`Failed to fetch dealerships: ${res.status}`);
    }

    return res.json();
}
