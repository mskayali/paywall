<?php

namespace mskayali\paywall\models;

# Currency Codes

enum CurrencyCodeId: int
{
    case TRY = 1;
    case USD = 2;
    case EUR = 3;
    case BAM = 4;
    case MKD = 5;
    case ALL = 6;
    case GBP = 7;
    case AUD = 8;
    case CHF = 9;
    case BRL = 10;
    case PLN = 11;
    case MXN = 12;
    case PEN = 13;
    case BGN = 14;
    case CZK = 15;
    case DKK = 16;
    case HRK = 17;
    case HUF = 18;
    case ISK = 19;
    case NOK = 20;
    case RON = 21;
    case SEK = 22;
    case PHP = 23;
    case SGD = 24;
    case NZD = 25;
    case ARS = 26;
    case CLP = 27;
    case COP = 28;
    case CRC = 29;
    case UYU = 30;
    case VES = 31;
    case CNY = 32;
    case THB = 33;

    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}
enum SubscriptionType: int
{
    case UNLIMITED = 1; // Unlimited type - continues charging at specified intervals until subscription is stopped
    case FOREACH = 2; // Count-based type - charges for the specified number of periods. Automatically stops when count is reached. Example: a monthly count-based subscription set to 10 will charge 10 times at 1-month intervals.
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}


enum RecurringPeriodType: int
{
    case DAILY = 1; // Daily
    case WEEKLY = 2; // Weekly
    case BIWEEKLY = 3; // Biweekly
    case MONTHLY = 4; // Monthly
    case QUARTERLY = 5; // Quarterly
    case SEMIANNUAL = 6; // Semi-annual
    case NINE_MONTHS = 7; // Nine months
    case ANNUAL = 8; // Annual


    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum ItemsType: int
{
    case MEMBERSHIP_ACCOUNT = 1;
    case PRODUCT = 2;
    case SERVICE = 3;
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum ChannelType: int
{
    case API = 1;
    case WEB = 2;
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum BrandId: int
{
    case PAYU = 10;
    // case Ingenico = 20; //comming soon
    // case Hugin = 30; //comming soon
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum CardBrandId: int
{
    case VISA = 1; // Visa
    case MASTERCARD = 2; // MasterCard
    case AMEX = 3; // Amex
    case TROY = 4; // Troy
    case DINERS = 5; // Diners
    case JCB = 6; // Jcb
    case CUP = 7; // Cup
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum ActivityTypeId: int
{
    // 1: Domestic, 2: International, 3: On-us, 4: Shared Brand, 5: Other
    case OTHER = 5;
    case DOMESTIC = 2;
    case ONUS = 3;
    case SHARED_BRAND = 4;
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum CardTypeId: int
{
    case OTHER = 0;
    case CREDIT = 1;
    case DEBIT = 2;
    case PREPAID = 3;
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum CurrencyId: int
{
    case TRY = 1;
    case USD = 2;
    case EUR = 3;
    case BAM = 4;
    case MKD = 5;
    case ALL = 6;
    case GBP = 7;
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum PaymentChannel: int
{
    case Async = 1;
    case Socket = 2;

    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum PaymentStatusId: int
{
    // 1: Created, 2: Sent to Device, 3: Not Sent to Device, 4: Success, 5: Failed, 6: Unknown, 7: Firebase Notification Failed, 8: Socket Notification Failed, 9: Firebase Notification Sent, 10: Socket Notification Sent, 11: Processing by Device, 12: Reversed (Sale/Cancel/Refund)
    case CREATED = 1; // Created
    case SENT_TO_DEVICE = 2; // Sent to Device
    case NOT_SENT_TO_DEVICE = 3; // Not Sent to Device
    case SUCCESS = 4; // Success
    case FAILED = 5; // Failed
    case UNKNOWN = 6; // Unknown
    case NOT_SENT_NOTIFICATION_FIREBASE = 7; // Notification Failed (
    case NOT_SENT_NOTIFICATION_SOCKET = 8; // Notification Failed (Socket)
    case SENT_NOTIFICATION_FIREBASE = 9; // Notification Sent (Firebase)
    case SENT_NOTIFICATION_SOCKET = 10; // Notification Sent (Socket)
    case PROCESSING_BY_DEVICE = 11; // Processing by Device
    case REVERSED = 12; // Reversed (Sale/Cancel/Refund)
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}
enum PaymentTermId: int
{
    case NEXT_DAY = 1; // Next Day
    case WEEKLY = 2; // Weekly
    case ONE_DAY = 3; // 1 Day
    case TWO_DAYS = 4; // 2 Days
    case THREE_DAYS = 5; // 3 Days
    case FOUR_DAYS = 6; // 4 Days
    case FIVE_DAYS = 7; // 5 Days
    case SIX_DAYS = 8; // 6 Days
    case SEVEN_DAYS = 9; // 7 Days
    case EIGHT_DAYS = 10; // 8 Days
    case NINE_DAYS = 11; // 9 Days
    case TEN_DAYS = 12; // 10 Days
    case ELEVEN_DAYS = 13; // 11 Days
    case TWELVE_DAYS = 14; // 12 Days
    case THIRTEEN_DAYS = 15; // 13 Days
    case FOURTEEN_DAYS = 16; // 14 Days
    case FIFTEEN_DAYS = 17; // 15 Days
    case SIXTEEN_DAYS = 18; // 16 Days
    case SEVENTEEN_DAYS = 19; // 17 Days
    case EIGHTEEN_DAYS = 20; // 18 Days
    case NINETEEN_DAYS = 21; // 19 Days
    case TWENTY_DAYS = 22; // 20 Days
    case TWENTY_ONE_DAYS = 23; // 21 Days
    case TWENTY_TWO_DAYS = 24; // 22 Days
    case TWENTY_THREE_DAYS = 25; // 23 Days
    case TWENTY_FOUR_DAYS = 26; // 24 Days
    case TWENTY_FIVE_DAYS = 27; // 25 Days
    case TWENTY_SIX_DAYS = 28; // 26 Days
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum PaymentTypeId: int
{
    // 1: Sale/Payment, 2: Cancellation, 3: Refund, 4: Unknown
    case SALE = 1; // Sale/Payment
    case CANCELLATION = 2; // Cancellation
    case REFUND = 3; // Refund
    case UNKNOWN = 4; // Unknown
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum Provider: int
{
    case Papara = 10;
    case Vepara = 20;
    case Sipay = 30;
    case Param = 40;
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum RegionId: int
{
    case TURKEY = 1; // Turkey
    // case AMERICA = 2; // America - coming soon
    // case GLOBAL = 3; // Global - coming soon
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum RegionCountry: int
{
    case TR = 1; // TURKEY
    case DE = 2; // GERMANY
    case GB = 3; // UNITED KINGDOM
    case US = 4; // UNITED STATES
    case CN = 5; // CHINA
    case HR = 6; // CROATIA
    case AL = 7; // ALBANIA
    case NL = 8; // NETHERLANDS
    case AU = 9; // AUSTRALIA
    case AT = 10; // AUSTRIA
    case IT = 11; // ITALY
    case CH = 12; // SWITZERLAND
    case BR = 13; // BRAZIL
    case PL = 14; // POLAND
    case MX = 15; // MEXICO
    case EC = 16; // ECUADOR
    case PE = 17; // PERU
    case FI = 18; // FINLAND
    case BE = 19; // BELGIUM
    case BG = 20; // BULGARIA
    case CY = 21; // CYPRUS
    case CZ = 22; // CZECH REPUBLIC
    case DK = 23; // DENMARK
    case EE = 24; // ESTONIA
    case ES = 25; // SPAIN
    case FR = 26; // FRANCE
    case UK = 27; // UNITED KINGDOM (alternative: GB)
    case GR = 28; // GREECE
    case HU = 29; // HUNGARY
    case IE = 30; // IRELAND
    case IS = 31; // ICELAND
    case LI = 32; // LIECHTENSTEIN
    case LT = 33; // LITHUANIA
    case LU = 34; // LUXEMBOURG
    case LV = 35; // LATVIA
    case MC = 36; // MONACO
    case MT = 37; // MALTA
    case NO = 38; // NORWAY
    case PT = 39; // PORTUGAL
    case RO = 40; // ROMANIA
    case SE = 41; // SWEDEN
    case SI = 42; // SLOVENIA
    case SK = 43; // SLOVAKIA
    case SM = 44; // SAN MARINO
    case PH = 45; // PHILIPPINES
    case SG = 46; // SINGAPORE
    case NZ = 47; // NEW ZEALAND
    case AR = 48; // ARGENTINA
    case CL = 49; // CHILE
    case CO = 50; // COLOMBIA
    case CR = 51; // COSTA RICA
    case UY = 52; // URUGUAY
    case VE = 53; // VENEZUELA
    case TH = 54; // THAILAND
    case BA = 55; // BOSNIA AND HERZEGOVINA
    case MK = 56; // NORTH MACEDONIA
    case XK = 57; // KOSOVA (ISO’da resmi değil ama yaygın olarak XK kullanılır)

    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum TaxGroupId: int
{
    case KDV0 = 0;
    case KDV1 = 1;
    case KDV10 = 10;
    case KDV20 = 20;
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum StatusId: int
{
    case Waiting = 1;
    case Success = 2;
    case Unsuccessful = 3;
    case InProgress = 4;
    case Abandoned = 5;
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum TypeId: int
{
    case SALE = 1; // Sale/Payment
    case CANCELLATION = 2; // Cancellation
    case REFUND = 3; // Refund
    case ABANDONED = 4; // Abandoned
    case MATCHED_REFUND = 5; // Matched Refund
    case UNMATCHED_REFUND = 6; // Unmatched Refund
    case PRE_AUTH = 7; // Pre-authorization
    case PRE_AUTH_COMPLETION = 8; // Pre-authorization Completion
    case LOYALTY_INSTALLMENT = 9; // Loyalty Installment
    case LOYALTY_POINT_INQUIRY = 10; // Loyalty Point Inquiry
    case LOYALTY_POINT_USAGE = 11; // Loyalty Point Usage
    case QR_CREATE = 12; // QR Creation
    case QR_INQUIRY = 13; // QR Inquiry
    case POINT_SALE = 14; // Points Sale
    case POINT_INSTALLMENT = 15; // Points Installment

    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum UnitCodeId: int
{
    # Unit Codes
    case KILOGRAM = 1; // Kilogram
    case PACKAGE = 2; // Package
    case GRAM = 3; // Gram
    case PIECE = 4; // Quantity
    case LITER = 5; // Liter
    case TON = 6; // Ton
    case DEKAR = 7; // Decare
    case DONUM = 8; // Donum
    case METER = 9; // Meter
    case KILOMETER = 10; // Kilometer
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum PaymentMethodId: int
{

    case CASH = 1; // Cash
    case BKMTTechPos = 2; // BKMTechPos (Credit Card)
    case Multinet = 3; // Multinet
    case ExternalMealCards = 4; // External Meal Cards
    case Metropol = 5; // Metropol
    case ExternalPaymentGateways = 6; // External Payment Gateways
    case NoPayment = 7; // No Payment
    case BankTransfer = 8; // Bank Transfer
    case OpenAccount = 9; // Open Account
    case TicketRestaurant = 10; // Ticket Restaurant
    case Isbank = 11; // Isbank
    case ExternalClosedCircuit = 12; // External Closed Circuit
    case Paye = 13; // Paye
    case IstanbulCard = 14; // Istanbul Card
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum CustomerType: int
{
    case UNKNOWN = 0; // Unknown
    case INDIVIDUAL = 1; // Individual
    case COMPANY = 2; // Company
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum WalletOwnerType: int
{
    case INDIVIDUAL = 1; // Individual
    case COMPANY = 2; // Company
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum WalletTransactionType: int
{
    case DEPOSIT = 1; // Deposit
    case WITHDRAW = 2; // Withdraw
    case SALE = 3; // Sale
    case TRANSFER = 4; // Transfer
    case GIFT_BALANCE_LOAD = 5; // Gift Balance Load
    case GIFT_BALANCE_USAGE = 6; // Gift Balance Usage
    case GIFT_BALANCE_EXPIRED = 7; // Gift Balance Expired
    case CASHBACK = 8; // Cashback
    case BONUS = 9; // Bonus
    case REFUND = 10; // Refund
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum CommissionLevel: int
{
    case MERCHANT = 1; // Merchant
    case WALLET_OWNER = 2; // WalletOwner
    case WALLET = 3; // Wallet
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum CommissionConditionType: int
{
    case NONE = 0; // None
    case QUANTITY_BASED = 1; // Quantity Based
    case AMOUNT_BASED = 2; // Amount Based
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}


enum CommissionCostType: int
{
    case FIXED = 1; // Fixed cost
    case PERCENTAGE = 2; // Percentage cost
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}


enum CashbackType: int
{
    case AMOUNT = 1; // Cashback applied as fixed amount
    case PERCENTAGE = 2; // Cashback applied as percentage
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}


enum LimitCategory: int
{
    case DEPOSIT = 1; // Deposit
    case WITHDRAW = 2; // Withdraw
    case TRANSFER = 3; // Transfer
    case SALE = 4; // Sale/Spending
    case ALL = 5; // All
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}


enum LimitType: int
{
    case DAILY = 1; // Daily
    case MONTHLY = 2; // Monthly
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}


enum LimitUsageType: int
{
    case AMOUNT = 1; // Amount
    case QUANTITY = 2; // Quantity
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

# Feedback Types

enum FeedbackType: int
{
    case SUCCESSFUL_PAYMENT = 1; // Successful Payment
    case UNSUCCESSFUL_PAYMENT = 2; // Unsuccessful Payment
    case REFUND = 3; // Refund
    case PARTIAL_REFUND = 4; // Partial Refund
    case CANCELLATION = 5; // Cancellation
    case APM_SUCCESSFUL_PAYMENT = 6; // APM - Successful Payment
    case APM_UNSUCCESSFUL_PAYMENT = 7; // APM - Unsuccessful Payment
    case APM_REFUND = 8; // APM - Refund
    case APM_PARTIAL_REFUND = 9; // APM - Partial Refund
    case PAYOUT_SUCCESSFUL_PAYMENT = 10; // Payout - Successful Payment
    case PAYOUT_UNSUCCESSFUL_PAYMENT = 11; // Payout - Unsuccessful Payment
    case PHYSICAL_POS_SUCCESSFUL_PAYMENT = 12; // Physical POS - Successful Payment
    case PHYSICAL_POS_UNSUCCESSFUL_PAYMENT = 13; // Physical POS - Unsuccessful Payment
    case PHYSICAL_POS_CANCELLATION = 14; // Physical POS - Cancellation
    case APM_CANCELLATION = 15; // APM - Cancellation
}

# Payment Channels
enum PaymentChannelId: int
{
    case WEB = 1; // Web
    case ANDROID = 2; // Android
    case IOS = 3; // IOS
    case CUSTOM = 4; // Custom
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

# Payment Statuses
enum PaymentProcessStatusId: int
{
    case CREATED = 1; // Created
    case STARTED = 2; // Started
    case WAITING_FOR_FINALIZATION = 3; // Waiting for Finalization
    case SUCCESS = 4; // Success
    case FAILED = 5; // Failed
    case PAYJUMP = 6; // PayJump
    case FAILED_IN_QUERY = 7; // Failed (In Query)
    case INTERMEDIATE_PROCESS = 8; // Intermediate Process
    case QUERY_STARTED_PAYJUMP = 9; // Query Started (PayJump)
    case QUERY_ENDED_PAYJUMP = 10; // Query Ended (PayJump)
    case PROVIDER_FEEDBACK = 11; // Provider Feedback
    case CANCELED = 12; // Canceled
    case MARKED_AS_FRAUD = 13; // Marked as Fraud
    case PENDING = 14; // Pending
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

# Payment Types

enum PaymentProcessTypeId: int
{
    case SALE = 1; // Sale
    case REFUND = 2; // Refund
    case CANCELLATION = 3; // Cancellation
    case PARTIAL_REFUND = 4; // Partial Refund
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

# Payment Methods

enum PaymentMethodProcessId: int
{
    case THREE_D = 1; // 3D
    case NON_SECURE = 2; // NonSecure
    case THREE_D_PRE_AUTH = 3; // 3D (Pre-authorization)
    case NON_SECURE_PRE_AUTH = 4; // NonSecure (Pre-authorization)
    case INSURANCE = 5; // Insurance (First8 - Last4)
    case UNKNOWN = 6; // Unknown
    case OTP = 7; // Otp
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}



# IP List

enum PayWallIpList: string
{
    # IP Addresses
    case GlobalProd = '35.245.203.135';
    case GlobalTest = '35.212.71.70';
    case TurkiyeProd = '101.44.33.138';
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

# Shipping Types

enum ShippingTypeId: int
{
    case NO_SHIPPING_COST = 0; // No shipping cost
    case DEDUCT_FROM_ME_ADD_TO_SELLER = 1; // Deduct from platform, add to seller
    case DEDUCT_FROM_SELLER_ADD_TO_ME = 2; // Deduct from seller, add to platform
    case TAKE_ACTION = 3; // Take action
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}
# Marketplace Value Date Types

enum ValueDateTypeId: int
{
    case PLUS_DAY = 1; // Adds the given value as (+) days to the payment approval date
    case A_DAY_OF_WEEK = 2; // The given value represents a day of the week. E.g., if value is 2, payment reflects on the first Tuesday after approval
    case A_DAY_OF_MONTH = 3; // The given value represents a day of the month. E.g., if value is 21, payment reflects on the 21st of the next month after approval
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

# Member Types

enum MerchantTypeId: int
{
    case INDIVIDUAL = 1; // Individual
    case PERSONAL_COMPANY = 2; // Sole Proprietorship
    case CORPORATE_COMPANY = 3; // Limited/Joint Stock Company
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

# Card Transaction Types

enum CardTransactionTypeId: int
{
    case REQUEST_RECEIVED = 1; // Request Received
    case CREATED = 2; // Created
    case NOT_CREATED = 3; // Not Created
    case BALANCE_LOADED = 4; // Balance Loaded
    case BALANCE_DEDUCTED = 5; // Balance Deducted
    case DEACTIVATED = 6; // Deactivated
    case ACTIVATED = 7; // Activated
    case DELETED = 8; // Deleted
    case UPDATED = 9; // Updated
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

# APM
enum  EnumsAPM: string
{
    case Papara = 'Papara';
    case MetropolCard = 'MetropolCard';
    case Edenred = 'Edenred';
    case Paye = 'Paye';
    case WeChat = 'PW_WeChat';
    case HepsiPay = 'HepsiPay';
    case YKBWorldPay = 'YKBWorldPay';
    case GarantiPay = 'GarantiPay';
    case Stripe = 'Stripe';
    case GiroPay = 'PW_GiroPay';
    case Ideal = 'PW_Ideal';
    case AliPay = 'PW_AliPay';
    case MyBank = 'PW_MyBank';
    case Bancontact = 'PW_Bancontact';
    case Sofort = 'PW_Sofort';
    case Multibanco = 'PW_Multibanco';
    case SafetyPay = 'PW_SafetyPay';
    case Przelewy24 = 'PW_Przelewy24';
    case Boleto = 'PW_Boleto';
    case Enterfinland = 'PW_Enterfinland';
    case Sepa = 'PW_Sepa';
    case DragonPay = 'PW_DragonPay';
    case Enets = 'PW_Enets';
    case PayU = 'PW_PayU';
    case Poli = 'PW_Poli';
    case Trustly = 'PW_Trustly';
    case AstroPayCard = 'PW_AstroPayCard';
    case AstroPayDirect = 'PW_AstroPayDirect';
    case Zimpler = 'PW_Zimpler';
    case Krungthaibank = 'PW_Krungthaibank';
    case Krungsribank = 'PW_Krungsribank';
    case Singpost = 'PW_Singpost';
    case EPS = 'PW_EPS';
    case Siamcommercialbank = 'PW_Siamcommercialbank';
    case Masterpass = 'Masterpass_IFrame';
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}




enum PaymentChannelType: int
{
    case ApiConnection = 1; // API Connection
    case CommonPage = 2; // Common Payment Page
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum PaywatchActionId: int
{
    case REPORT_ONLY = 1; // Report only
    case CHANGE_PAYMENT_STATUS = 2; // Change payment status
    case CHANGE_PAYMENT_STATUS_AND_CANCEL_IF_SUCCESSFUL = 3; // Change payment status and cancel (if successful)
    case CHANGE_PAYMENT_STATUS_AND_SEND_FEEDBACK = 4; // Change payment status and send feedback
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum PaywatchSupportedPaymentStatus: int
{
    case STARTED = 2; // Started
    case UNSUCCESSFUL = 5; // Failed
    case UNSUCCESSFUL_IN_QUERY = 7; // Failed in query
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum PaymentStatus: int
{
    case Created = 1; // Created
    case StartedPaywallLink = 2; // Started (Paywall Link)
    case StartedProviderLink = 3; // Started (Provider Link)
    case Successful = 4; // Success
    case Unsuccessful = 5; // Failed
    case UnsuccessfulInQuery = 6; // Failed (In Query)
    case OtpRequestStarted = 7; // OTP Request Started
    case OtpRequestSuccessful = 8; // OTP Request Successful
    case OtpRequestUnsuccessful = 9; // OTP Request Unsuccessful
    case OtpApprovalStarted = 10; // OTP Approval Started
    case OtpApprovalSuccessful = 11; // OTP Approval Unsuccessful
    case RefundStarted = 12; // Refund Started
    case QrCreated = 13; // QR Created
    case PaymentStarted = 14; // Payment Started

    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum PaymentType: int
{
    case Sale = 1; // Sale
    case Refund = 2; // Refund
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}



enum IndustryTypeId: int
{
    case FOOD = 1; // Food
    case TEXTILE = 2; // Textile
    // case EDUCATION = 3; // Education
    // case HEALTH = 4; // Health
    // case ELECTRONICS = 5; // Electronics
    // case FURNITURE = 6; // Furniture
    // case TRAVEL = 7; // Travel
    // case ENTERTAINMENT = 8; // Entertainment
    // case OTHER = 9; // Other
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum FocusedFeature: string
{
    case OTP = 'otp';
    case QR = 'qr';
    case CHECKOUT = 'checkout';
    case DIRECTPAY = 'directpay';
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum DiscountOwnerType: int
{
    case NO_DISCOUNT = 0; // No discount
    case PLATFORM = 1; // Platform
    case SELLER = 2; // Seller
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}

enum DiscountType: int
{
    case AMOUNT = 1; // Amount
    case PERCENTAGE = 2; // Percentage
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}
enum LanguageId: int
{
    case TURKISH = 1; // Turkish
    case ENGLISH = 2; // English
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}


enum LoyaltyCardBrandId: int
{
    case WORLD = 1; // World
    case BONUS = 2; // Bonus
    case MAXIMUM = 3; // Maximum
    case AXESS = 4; // Axess
    case PARAF = 5; // Paraf
    case CARDFINANS = 6; // Cardfinans
    case COMBO = 7; // Combo
    case ADVANTAGE = 8; // Advantage
    case SAGLAM_KART = 9; // Saglam Card
    public static function fromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === strtoupper($name)) {
                return $case;
            }
        }
        return null;
    }
}
